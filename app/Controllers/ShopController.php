<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\View;
use App\Models\Category;
use App\Models\Product;

final class ShopController
{
    public function index(): void
    {
        $filters = [
            'q'        => (string) input('q', ''),
            'category' => (string) input('category', ''),
            'min'      => (string) input('min', ''),
            'max'      => (string) input('max', ''),
            'sort'     => (string) input('sort', 'newest'),
        ];

        $page = max(1, (int) input('page', 1));
        $result = Product::paginate($filters, $page, (int) Config::get('shop.per_page', 6));

        View::render('shop/index', [
            'title'      => 'Shop',
            'filters'    => $filters,
            'categories' => Category::all(),
            'result'     => $result,
        ]);
    }

    public function show(): void
    {
        $product = Product::find((int) input('id', 0));

        if ($product === null || (int) $product['is_active'] !== 1) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Product not found']);
            return;
        }

        View::render('shop/show', [
            'title'   => $product['name'],
            'product' => $product,
            'related' => Product::others((int) $product['id'], 3),
        ]);
    }
}
