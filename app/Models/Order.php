<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use RuntimeException;

final class Order
{
    public const STATUSES = ['pending', 'paid', 'shipped', 'cancelled'];

    /**
     * Place an order from cart lines.
     *
     * Runs in one transaction: the products are re-read with FOR UPDATE so two
     * shoppers cannot buy the last item at the same time, prices are taken
     * from the database rather than the browser, stock is decremented with a
     * guarded UPDATE, and anything that fails rolls the whole order back.
     */
    public static function place(int $userId, array $lines, array $shipping): array
    {
        if ($lines === []) {
            throw new RuntimeException('Your cart is empty.');
        }

        return Database::transaction(function () use ($userId, $lines, $shipping): array {
            $ids = array_map(static fn (array $line): int => (int) $line['product']['id'], $lines);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));

            $locked = Database::all(
                "SELECT id, name, price, stock, is_active FROM products WHERE id IN ($placeholders) FOR UPDATE",
                $ids
            );
            $byId = [];
            foreach ($locked as $row) {
                $byId[(int) $row['id']] = $row;
            }

            $subtotal = 0.0;
            $prepared = [];

            foreach ($lines as $line) {
                $id = (int) $line['product']['id'];
                $quantity = max(1, (int) $line['quantity']);
                $row = $byId[$id] ?? null;

                if ($row === null || (int) $row['is_active'] !== 1) {
                    throw new RuntimeException('A product in your cart is no longer available.');
                }
                if ((int) $row['stock'] < $quantity) {
                    throw new RuntimeException(sprintf(
                        'Only %d left of "%s". Please lower the quantity.',
                        (int) $row['stock'],
                        $row['name']
                    ));
                }

                $unitPrice = (float) $row['price'];
                $subtotal += $unitPrice * $quantity;
                $prepared[] = [
                    'product_id' => $id,
                    'name'       => $row['name'],
                    'unit_price' => $unitPrice,
                    'quantity'   => $quantity,
                    'line_total' => $unitPrice * $quantity,
                ];
            }

            $shippingCost = $shipping['shipping'] ?? 0.0;
            $total = round($subtotal + (float) $shippingCost, 2);
            $reference = order_reference();

            Database::run(
                'INSERT INTO orders (user_id, reference, status, subtotal, shipping, total,
                                     ship_name, ship_phone, ship_address)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $userId,
                    $reference,
                    'pending',
                    number_format($subtotal, 2, '.', ''),
                    number_format((float) $shippingCost, 2, '.', ''),
                    number_format($total, 2, '.', ''),
                    $shipping['name'],
                    $shipping['phone'],
                    $shipping['address'],
                ]
            );

            $orderId = (int) Database::pdo()->lastInsertId();

            foreach ($prepared as $item) {
                Database::run(
                    'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total)
                     VALUES (?, ?, ?, ?, ?, ?)',
                    [
                        $orderId,
                        $item['product_id'],
                        $item['name'],
                        number_format($item['unit_price'], 2, '.', ''),
                        $item['quantity'],
                        number_format($item['line_total'], 2, '.', ''),
                    ]
                );

                $affected = Database::run(
                    'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?',
                    [$item['quantity'], $item['product_id'], $item['quantity']]
                )->rowCount();

                if ($affected !== 1) {
                    throw new RuntimeException('Stock changed while you were checking out. Please try again.');
                }
            }

            return [
                'id'        => $orderId,
                'reference' => $reference,
                'subtotal'  => round($subtotal, 2),
                'shipping'  => (float) $shippingCost,
                'total'     => $total,
            ];
        });
    }

    public static function forUser(int $userId): array
    {
        return Database::all(
            'SELECT o.*, (SELECT COUNT(*) FROM order_items i WHERE i.order_id = o.id) AS item_count
               FROM orders o
              WHERE o.user_id = ?
              ORDER BY o.created_at DESC, o.id DESC',
            [$userId]
        );
    }

    public static function findForUser(int $orderId, int $userId): ?array
    {
        return Database::one('SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1', [$orderId, $userId]);
    }

    public static function items(int $orderId): array
    {
        return Database::all('SELECT * FROM order_items WHERE order_id = ? ORDER BY id', [$orderId]);
    }

    public static function adminAll(?string $status = null): array
    {
        $sql = 'SELECT o.*, u.name AS customer_name, u.email AS customer_email,
                       (SELECT COUNT(*) FROM order_items i WHERE i.order_id = o.id) AS item_count
                  FROM orders o JOIN users u ON u.id = o.user_id';
        $params = [];

        if ($status !== null && in_array($status, self::STATUSES, true)) {
            $sql .= ' WHERE o.status = ?';
            $params[] = $status;
        }

        return Database::all($sql . ' ORDER BY o.created_at DESC, o.id DESC LIMIT 100', $params);
    }

    public static function updateStatus(int $orderId, string $status): bool
    {
        if (!in_array($status, self::STATUSES, true)) {
            return false;
        }

        return Database::run('UPDATE orders SET status = ? WHERE id = ?', [$status, $orderId])->rowCount() === 1;
    }

    public static function stats(): array
    {
        return [
            'orders'   => (int) Database::value('SELECT COUNT(*) FROM orders'),
            'revenue'  => (float) Database::value("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'"),
            'pending'  => (int) Database::value("SELECT COUNT(*) FROM orders WHERE status = 'pending'"),
            'products' => (int) Database::value('SELECT COUNT(*) FROM products WHERE is_active = 1'),
            'low'      => (int) Database::value('SELECT COUNT(*) FROM products WHERE stock < 5'),
        ];
    }
}
