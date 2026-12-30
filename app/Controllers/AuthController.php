<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\User;

final class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('shop');
        }

        View::render('auth/login', [
            'title'  => 'Sign in',
            'errors' => [],
            'email'  => '',
            'next'   => (string) input('next', ''),
        ]);
    }

    public function login(): void
    {
        $email = (string) input('email', '');
        $password = (string) ($_POST['password'] ?? '');
        $next = (string) input('next', '');

        $user = Auth::attempt($email, $password);

        if ($user === null) {
            http_response_code(422);
            View::render('auth/login', [
                'title'  => 'Sign in',
                'errors' => ['email' => 'That email and password do not match.'],
                'email'  => $email,
                'next'   => $next,
            ]);
            return;
        }

        Auth::login($user);
        flash('success', 'Welcome back, ' . $user['name'] . '.');

        redirect($next !== '' && str_starts_with($next, 'admin') && $user['role'] === 'admin' ? $next : 'shop');
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            redirect('shop');
        }

        View::render('auth/register', [
            'title'  => 'Create an account',
            'errors' => [],
            'values' => ['name' => '', 'email' => ''],
        ]);
    }

    public function register(): void
    {
        $values = [
            'name'  => (string) input('name', ''),
            'email' => (string) input('email', ''),
        ];
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

        if (mb_strlen($values['name']) < 3) {
            $errors['name'] = 'Please enter your name.';
        }

        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'That email address does not look right.';
        } elseif (User::findByEmail($values['email']) !== null) {
            $errors['email'] = 'An account with this email already exists.';
        }

        if (strlen($password) < 8) {
            $errors['password'] = 'Use at least 8 characters.';
        }

        if ($errors !== []) {
            http_response_code(422);
            View::render('auth/register', ['title' => 'Create an account', 'errors' => $errors, 'values' => $values]);
            return;
        }

        $userId = User::create($values['name'], $values['email'], $password);
        Auth::login(User::find($userId));
        flash('success', 'Your account is ready.');
        redirect('shop');
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'Signed out.');
        redirect('home');
    }
}
