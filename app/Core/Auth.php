<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\User;

final class Auth
{
    private static ?array $cached = null;

    /** Check an email and password pair. Returns the user row or null. */
    public static function attempt(string $email, string $password): ?array
    {
        $user = User::findByEmail($email);
        if ($user === null || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            User::updatePassword((int) $user['id'], $password);
        }

        return $user;
    }

    public static function login(array $user): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['user_id'] = (int) $user['id'];
        Csrf::rotate();
        self::$cached = $user;
    }

    public static function user(): ?array
    {
        if (self::$cached !== null) {
            return self::$cached;
        }

        $id = $_SESSION['user_id'] ?? null;
        if ($id === null) {
            return null;
        }

        self::$cached = User::find((int) $id);

        return self::$cached;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? null) === 'admin';
    }

    public static function requireLogin(string $next = ''): void
    {
        if (self::check()) {
            return;
        }

        flash('error', 'Please sign in to continue.');
        redirect('login', $next !== '' ? ['next' => $next] : []);
    }

    /** Role gate for the admin area. Anything but an admin gets a 403 page. */
    public static function requireAdmin(): void
    {
        self::requireLogin('admin');

        if (!self::isAdmin()) {
            http_response_code(403);
            View::render('errors/403', ['title' => 'Forbidden']);
            exit;
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        self::$cached = null;
    }
}
