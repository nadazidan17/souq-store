<?php
declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\HomeController;
use App\Controllers\OrderController;
use App\Controllers\ShopController;
use App\Core\Csrf;
use App\Core\Router;

require __DIR__ . '/../app/bootstrap.php';

Csrf::guard();

$router = new Router();

$router->get('home', [HomeController::class, 'index']);
$router->get('shop', [ShopController::class, 'index']);
$router->get('product', [ShopController::class, 'show']);

$router->get('cart', [CartController::class, 'index']);
$router->post('cart/add', [CartController::class, 'add']);
$router->post('cart/update', [CartController::class, 'update']);
$router->post('cart/remove', [CartController::class, 'remove']);

$router->get('checkout', [CheckoutController::class, 'index']);
$router->post('checkout/place', [CheckoutController::class, 'place']);
$router->get('order', [CheckoutController::class, 'confirmation']);

$router->get('orders', [OrderController::class, 'index']);
$router->get('orders/show', [OrderController::class, 'show']);

$router->get('login', [AuthController::class, 'showLogin']);
$router->post('login', [AuthController::class, 'login']);
$router->get('register', [AuthController::class, 'showRegister']);
$router->post('register', [AuthController::class, 'register']);
$router->post('logout', [AuthController::class, 'logout']);

$router->get('admin', [AdminController::class, 'dashboard']);
$router->get('admin/products', [AdminController::class, 'products']);
$router->get('admin/product', [AdminController::class, 'productForm']);
$router->post('admin/product/save', [AdminController::class, 'productSave']);
$router->post('admin/product/delete', [AdminController::class, 'productDelete']);
$router->get('admin/orders', [AdminController::class, 'orders']);
$router->post('admin/order/status', [AdminController::class, 'orderStatus']);

$route = isset($_GET['r']) && is_string($_GET['r']) ? $_GET['r'] : 'home';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $route);
