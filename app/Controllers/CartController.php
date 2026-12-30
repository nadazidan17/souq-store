<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Cart;
use App\Models\Product;

final class CartController
{
    public function index(): void
    {
        $lines = Cart::lines();

        View::render('cart/index', [
            'title'  => 'Your cart',
            'lines'  => $lines,
            'totals' => Cart::totals($lines),
        ]);
    }

    public function add(): void
    {
        $productId = (int) input('product_id', 0);
        $quantity = max(1, (int) input('quantity', 1));
        $product = Product::find($productId);

        if ($product === null || (int) $product['is_active'] !== 1) {
            flash('error', 'That product is not available.');
            redirect('shop');
        }

        if ((int) $product['stock'] < $quantity) {
            flash('error', 'Only ' . (int) $product['stock'] . ' left in stock.');
            redirect('product', ['id' => $productId]);
        }

        Cart::add($productId, $quantity);
        flash('success', $product['name'] . ' added to your cart.');
        redirect('cart');
    }

    public function update(): void
    {
        if (($_POST['remove'] ?? '') !== '') {
            Cart::remove((int) $_POST['remove']);
            flash('success', 'Item removed.');
            redirect('cart');
        }

        $quantities = $_POST['quantity'] ?? [];
        if (is_array($quantities)) {
            foreach ($quantities as $productId => $quantity) {
                Cart::setQuantity((int) $productId, (int) $quantity);
            }
        }

        flash('success', 'Cart updated.');
        redirect('cart');
    }

    public function remove(): void
    {
        Cart::remove((int) input('product_id', 0));
        flash('success', 'Item removed.');
        redirect('cart');
    }
}
