<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

final class AdminController
{
    public function __construct()
    {
        Auth::requireAdmin();
    }

    public function dashboard(): void
    {
        View::render('admin/dashboard', [
            'title'     => 'Admin',
            'stats'     => Order::stats(),
            'recent'    => array_slice(Order::adminAll(), 0, 5),
            'lowStock'  => array_values(array_filter(
                Product::adminAll(),
                static fn (array $p): bool => (int) $p['stock'] < 5
            )),
        ]);
    }

    public function products(): void
    {
        View::render('admin/products', [
            'title'    => 'Products',
            'products' => Product::adminAll(),
        ]);
    }

    public function productForm(): void
    {
        $id = (int) input('id', 0);
        $product = $id > 0 ? Product::find($id) : null;

        View::render('admin/product-form', [
            'title'      => $product === null ? 'New product' : 'Edit product',
            'product'    => $product,
            'categories' => Category::all(),
            'errors'     => [],
            'values'     => $product ?? [
                'name'        => '',
                'description' => '',
                'price'       => '',
                'stock'       => 0,
                'category_id' => 1,
                'is_active'   => 1,
            ],
        ]);
    }

    public function productSave(): void
    {
        $id = (int) input('id', 0);
        $values = [
            'name'        => (string) input('name', ''),
            'description' => (string) input('description', ''),
            'price'       => (string) input('price', ''),
            'stock'       => (string) input('stock', '0'),
            'category_id' => (int) input('category_id', 0),
            'is_active'   => input('is_active', '0') === '1' ? 1 : 0,
        ];

        $errors = [];
        if (mb_strlen($values['name']) < 3) {
            $errors['name'] = 'Give the product a name.';
        }
        if (!is_numeric($values['price']) || (float) $values['price'] <= 0) {
            $errors['price'] = 'Price must be a positive number.';
        }
        if (!ctype_digit((string) $values['stock'])) {
            $errors['stock'] = 'Stock must be a whole number.';
        }
        if (Category::find((int) $values['category_id']) === null) {
            $errors['category_id'] = 'Pick a category.';
        }

        if ($errors !== []) {
            http_response_code(422);
            View::render('admin/product-form', [
                'title'      => $id > 0 ? 'Edit product' : 'New product',
                'product'    => $id > 0 ? Product::find($id) : null,
                'categories' => Category::all(),
                'errors'     => $errors,
                'values'     => $values + ['id' => $id],
            ]);
            return;
        }

        $savedId = Product::save($id > 0 ? $id : null, $values);
        flash('success', 'Product saved.');
        redirect('admin/product', ['id' => $savedId]);
    }

    public function productDelete(): void
    {
        Product::deactivate((int) input('id', 0));
        flash('success', 'Product hidden from the shop.');
        redirect('admin/products');
    }

    public function orders(): void
    {
        $status = (string) input('status', '');

        View::render('admin/orders', [
            'title'    => 'Orders',
            'orders'   => Order::adminAll($status !== '' ? $status : null),
            'status'   => $status,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function orderStatus(): void
    {
        $orderId = (int) input('id', 0);
        $status = (string) input('status', '');

        if (Order::updateStatus($orderId, $status)) {
            flash('success', 'Order status updated to ' . $status . '.');
        } else {
            flash('error', 'Could not update that order.');
        }

        redirect('admin/orders');
    }
}
