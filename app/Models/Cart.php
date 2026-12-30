<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Config;

/**
 * The cart lives in the session as product_id => quantity.
 * Prices and stock always come from the database, never from the session.
 */
final class Cart
{
    public static function raw(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function add(int $productId, int $quantity = 1): void
    {
        $quantity = max(1, $quantity);
        $cart = self::raw();
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        $_SESSION['cart'] = $cart;
    }

    public static function setQuantity(int $productId, int $quantity): void
    {
        $cart = self::raw();
        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }
        $_SESSION['cart'] = $cart;
    }

    public static function remove(int $productId): void
    {
        $cart = self::raw();
        unset($cart[$productId]);
        $_SESSION['cart'] = $cart;
    }

    public static function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    /** Cart lines joined with live product data. */
    public static function lines(): array
    {
        $cart = self::raw();
        if ($cart === []) {
            return [];
        }

        $products = Product::findMany(array_keys($cart));
        $lines = [];

        foreach ($cart as $productId => $quantity) {
            $product = $products[(int) $productId] ?? null;
            if ($product === null || (int) $product['is_active'] !== 1) {
                continue;
            }

            $unitPrice = (float) $product['price'];
            $lines[] = [
                'product'    => $product,
                'quantity'   => (int) $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $unitPrice * (int) $quantity,
            ];
        }

        return $lines;
    }

    /** @return array{subtotal: float, shipping: float, total: float} */
    public static function totals(?array $lines = null): array
    {
        $lines ??= self::lines();
        $subtotal = 0.0;
        foreach ($lines as $line) {
            $subtotal += (float) $line['line_total'];
        }

        $flat = (float) Config::get('shop.flat_shipping', 60);
        $freeOver = (float) Config::get('shop.free_shipping_over', 2000);

        $shipping = 0.0;
        if ($subtotal > 0 && $subtotal < $freeOver) {
            $shipping = $flat;
        }

        return [
            'subtotal' => round($subtotal, 2),
            'shipping' => round($shipping, 2),
            'total'    => round($subtotal + $shipping, 2),
        ];
    }
}
