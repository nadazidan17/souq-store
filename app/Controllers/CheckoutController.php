<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Cart;
use App\Models\Order;
use RuntimeException;

final class CheckoutController
{
    public function index(): void
    {
        Auth::requireLogin('checkout');

        $lines = Cart::lines();
        if ($lines === []) {
            flash('error', 'Your cart is empty.');
            redirect('shop');
        }

        $user = Auth::user();

        View::render('checkout/index', [
            'title'   => 'Checkout',
            'lines'   => $lines,
            'totals'  => Cart::totals($lines),
            'user'    => $user,
            'errors'  => [],
            'values'  => [
                'name'    => $user['name'],
                'phone'   => '',
                'address' => '',
            ],
        ]);
    }

    public function place(): void
    {
        Auth::requireLogin('checkout');

        $lines = Cart::lines();
        $totals = Cart::totals($lines);

        $values = [
            'name'    => (string) input('name', ''),
            'phone'   => (string) input('phone', ''),
            'address' => (string) input('address', ''),
        ];

        $errors = $this->validate($values);

        if ($lines === []) {
            $errors['cart'] = 'Your cart is empty.';
        }

        if ($errors !== []) {
            View::render('checkout/index', [
                'title'  => 'Checkout',
                'lines'  => $lines,
                'totals' => $totals,
                'user'   => Auth::user(),
                'errors' => $errors,
                'values' => $values,
            ]);
            return;
        }

        try {
            $order = Order::place((int) Auth::user()['id'], $lines, $values + $totals);
        } catch (RuntimeException $error) {
            View::render('checkout/index', [
                'title'  => 'Checkout',
                'lines'  => $lines,
                'totals' => $totals,
                'user'   => Auth::user(),
                'errors' => ['checkout' => $error->getMessage()],
                'values' => $values,
            ]);
            return;
        }

        Cart::clear();
        flash('success', 'Order ' . $order['reference'] . ' placed. Thank you!');
        redirect('order', ['id' => $order['id']]);
    }

    public function confirmation(): void
    {
        Auth::requireLogin();

        $order = Order::findForUser((int) input('id', 0), (int) Auth::user()['id']);
        if ($order === null) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Order not found']);
            return;
        }

        View::render('checkout/confirmation', [
            'title' => 'Order ' . $order['reference'],
            'order' => $order,
            'items' => Order::items((int) $order['id']),
        ]);
    }

    private function validate(array $values): array
    {
        $errors = [];

        if (mb_strlen($values['name']) < 3) {
            $errors['name'] = 'Please enter the full name for delivery.';
        }

        if (!preg_match('/^[0-9+\s-]{8,20}$/', $values['phone'])) {
            $errors['phone'] = 'Enter a phone number we can call about the delivery.';
        }

        if (mb_strlen($values['address']) < 10) {
            $errors['address'] = 'Please give a full address, including the city.';
        }

        return $errors;
    }
}
