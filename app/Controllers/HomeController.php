<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Category;
use App\Models\Product;

final class HomeController
{
    public function index(): void
    {
        View::render('home', [
            'title'      => 'A small store, built end to end',
            'featured'   => Product::featured(4),
            'categories' => Category::all(),
        ]);
    }
}
