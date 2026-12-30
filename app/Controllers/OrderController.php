<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Order;

final class OrderController
{
    public function index(): void
    {
        Auth::requireLogin('orders');

        View::render('orders/index', [
            'title'  => 'My orders',
            'orders' => Order::forUser((int) Auth::user()['id']),
        ]);
    }

    public function show(): void
    {
        Auth::requireLogin('orders');

        $order = Order::findForUser((int) input('id', 0), (int) Auth::user()['id']);
        if ($order === null) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Order not found']);
            return;
        }

        View::render('orders/show', [
            'title' => 'Order ' . $order['reference'],
            'order' => $order,
            'items' => Order::items((int) $order['id']),
        ]);
    }
}
