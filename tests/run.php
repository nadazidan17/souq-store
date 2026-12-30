<?php
declare(strict_types=1);

/**
 * End-to-end checks against a real MySQL database, no framework and no
 * browser. Run with:  php tests/run.php
 *
 * The test database is created, loaded from database/schema.sql and
 * database/seed.sql, then the models are exercised directly.
 */

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

require dirname(__DIR__) . '/app/bootstrap.php';

putenv('DB_NAME=souq_test');
Database::boot(['host' => '127.0.0.1', 'port' => (int) (getenv('DB_PORT') ?: 3306), 'name' => 'souq_test', 'user' => 'root', 'pass' => '']);
$config = require dirname(__DIR__) . '/config/config.php';
Database::boot($config['db']);

$failures = 0;
$checks = 0;

function check(string $label, bool $passed, string $detail = ''): void
{
    global $failures, $checks;
    $checks++;
    if (!$passed) {
        $failures++;
    }
    printf("%s %s%s\n", $passed ? 'PASS' : 'FAIL', $label, $detail !== '' ? ': ' . $detail : '');
}

function expect_throws(string $label, callable $work): void
{
    try {
        $work();
        check($label, false, 'no exception thrown');
    } catch (Throwable $error) {
        check($label, true, get_class($error) . ': ' . $error->getMessage());
    }
}

// ---------------------------------------------------------------- database
$db = Database::config();
Database::server()->exec('CREATE DATABASE IF NOT EXISTS `' . $db['name'] . '` CHARACTER SET utf8mb4');
require dirname(__DIR__) . '/tools/setup.php';

check('seed loaded 12 products', (int) Database::value('SELECT COUNT(*) FROM products') === 12);
check('seed loaded 4 categories', (int) Database::value('SELECT COUNT(*) FROM categories') === 4);
check('seed loaded 2 users', (int) Database::value('SELECT COUNT(*) FROM users') === 2);

// ---------------------------------------------------------------- passwords
$customer = User::findByEmail('customer@souq.test');
$admin = User::findByEmail('admin@souq.test');

check('password hash is not plain text', $customer !== null && $customer['password_hash'] !== 'Customer1234!');
check('seeded customer password verifies', password_verify('Customer1234!', $customer['password_hash']));
check('wrong password is rejected', Auth::attempt('customer@souq.test', 'nope') === null);
check('unknown email is rejected', Auth::attempt('ghost@souq.test', 'Customer1234!') === null);

$attempt = Auth::attempt('customer@souq.test', 'Customer1234!');
check('correct password signs in', $attempt !== null && $attempt['role'] === 'customer');
check('admin role is stored as admin', $admin['role'] === 'admin');

// ---------------------------------------------------------------- roles
$_SESSION['user_id'] = (int) $customer['id'];
Auth::logout();
$_SESSION['user_id'] = (int) $customer['id'];
check('customer is not an admin', Auth::check() && !Auth::isAdmin());

Auth::logout();
$_SESSION['user_id'] = (int) $admin['id'];
check('admin passes the role check', Auth::isAdmin());
Auth::logout();

// ---------------------------------------------------------------- catalogue
$page1 = Product::paginate([], 1, 6);
check('page 1 returns 6 products', count($page1['items']) === 6);
check('pagination total is 12', $page1['total'] === 12);
check('pagination reports 2 pages', $page1['pages'] === 2);

$page2 = Product::paginate([], 2, 6);
check('page 2 returns the other 6', count($page2['items']) === 6);
check('pages do not overlap', $page1['items'][0]['id'] !== $page2['items'][0]['id']);

$overflow = Product::paginate([], 99, 6);
check('page number above the last page clamps', $overflow['page'] === 2);

$search = Product::paginate(['q' => 'keyboard'], 1, 6);
$searchNames = array_column($search['items'], 'name');
check('search finds products by name and description', $search['total'] === 3 && in_array('Mechanical Keyboard', $searchNames, true), implode(', ', $searchNames));
$upper = Product::paginate(['q' => 'KEYBOARD'], 1, 6);
check('search is case insensitive', $upper['total'] === $search['total']);
$none = Product::paginate(['q' => 'zzzz'], 1, 6);
check('search returns nothing for an unknown word', $none['total'] === 0);

$lighting = Product::paginate(['category' => 'lighting'], 1, 6);
check('category filter returns 3 lighting products', $lighting['total'] === 3);

$priced = Product::paginate(['min' => 300, 'max' => 800], 1, 20);
$names = array_column($priced['items'], 'name');
sort($names);
check('price filter is inclusive', in_array('Desk Lamp', $names, true) && !in_array('Mechanical Keyboard', $names, true));

$sorted = Product::paginate(['sort' => 'price_asc'], 1, 3);
check('sort by price ascending', (float) $sorted['items'][0]['price'] <= (float) $sorted['items'][1]['price']);

// ---------------------------------------------------------------- cart maths
$_SESSION = [];
Cart::add(1, 2);   // 1850 x 2
Cart::add(7, 1);   // 640
$lines = Cart::lines();
$totals = Cart::totals($lines);
check('cart holds two distinct lines', count($lines) === 2);
check('cart subtotal is 4340.00', abs($totals['subtotal'] - 4340.00) < 0.001, (string) $totals['subtotal']);
check('shipping is free above 2000', $totals['shipping'] === 0.0);
check('total equals subtotal plus shipping', abs($totals['total'] - 4340.00) < 0.001);

$_SESSION = [];
Cart::add(5, 1);   // 320
$smallTotals = Cart::totals(Cart::lines());
check('shipping is charged below 2000', abs($smallTotals['shipping'] - 60.00) < 0.001);
check('small total is 380.00', abs($smallTotals['total'] - 380.00) < 0.001);

$_SESSION = [];
Cart::add(1, 2);
Cart::setQuantity(1, 0);
check('quantity 0 removes the line', Cart::count() === 0);

// ---------------------------------------------------------------- checkout
$_SESSION = [];
Cart::add(1, 2);   // 1850 x 2, stock 8
Cart::add(7, 1);   // 640, stock 12
$lines = Cart::lines();
$totals = Cart::totals($lines);
$stockBefore = (int) Database::value('SELECT stock FROM products WHERE id = 1');

$order = Order::place((int) $customer['id'], $lines, [
    'name' => 'Demo Customer', 'phone' => '01000000000', 'address' => '12 Nile Street, Cairo',
] + $totals);

check('order reference has the SQ- prefix', str_starts_with($order['reference'], 'SQ-'));
check('order total is 4340.00', abs($order['total'] - 4340.00) < 0.001, (string) $order['total']);
check('order rows written', (int) Database::value('SELECT COUNT(*) FROM order_items WHERE order_id = ?', [$order['id']]) === 2);
check('stock decremented by the quantity', (int) Database::value('SELECT stock FROM products WHERE id = 1') === $stockBefore - 2);
check('order belongs to the signed-in customer', (int) Database::value('SELECT user_id FROM orders WHERE id = ?', [$order['id']]) === (int) $customer['id']);

$stored = Database::one('SELECT * FROM orders WHERE id = ?', [$order['id']]);
check('stored total matches what was returned', abs((float) $stored['total'] - 4340.00) < 0.001);

$otherCustomer = Order::findForUser((int) $order['id'], (int) $admin['id']);
check('another user cannot open the order', $otherCustomer === null);

// ---------------------------------------------------------------- oversell
$_SESSION = [];
Cart::add(12, 5);   // stock is 2
$lines = Cart::lines();
$ordersBefore = (int) Database::value('SELECT COUNT(*) FROM orders');
$stockBefore = (int) Database::value('SELECT stock FROM products WHERE id = 12');

expect_throws('checkout refuses more than the stock', function () use ($customer, $lines): void {
    Order::place((int) $customer['id'], $lines, [
        'name' => 'Demo Customer', 'phone' => '01000000000', 'address' => '12 Nile Street, Cairo', 'shipping' => 60.0,
    ]);
});

check('failed checkout wrote no order', (int) Database::value('SELECT COUNT(*) FROM orders') === $ordersBefore);
check('failed checkout left stock alone', (int) Database::value('SELECT stock FROM products WHERE id = 12') === $stockBefore);

// ---------------------------------------------------------------- admin
check('status change is validated', Order::updateStatus((int) $order['id'], 'nonsense') === false);
check('valid status change applies', Order::updateStatus((int) $order['id'], 'shipped') === true);
check('status is stored', Database::value('SELECT status FROM orders WHERE id = ?', [$order['id']]) === 'shipped');

$hiddenId = Product::save(null, [
    'category_id' => 2, 'name' => 'Test Product', 'description' => 'Temporary',
    'price' => 100, 'stock' => 3, 'is_active' => 1,
]);
check('admin can create a product', Product::find($hiddenId) !== null);
Product::deactivate($hiddenId);
check('deactivated product leaves the shop', Product::paginate(['q' => 'Test Product'], 1, 6)['total'] === 0);

// ---------------------------------------------------------------- csrf
$token = Csrf::token();
check('csrf token is generated', strlen($token) >= 32);
check('csrf accepts the session token', Csrf::valid($token));
check('csrf rejects another token', !Csrf::valid(str_repeat('a', 64)));

// ---------------------------------------------------------------- summary
printf("\n%d checks, %d failed\n", $checks, $failures);
exit($failures === 0 ? 0 : 1);
