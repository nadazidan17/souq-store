<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function rotate(): void
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public static function valid(?string $token): bool
    {
        return is_string($token) && $token !== '' && hash_equals(self::token(), $token);
    }

    /** Abort the request when a POST arrives without a matching token. */
    public static function guard(): void
    {
        if (!request_is_post()) {
            return;
        }

        if (!self::valid($_POST['_token'] ?? null)) {
            http_response_code(419);
            View::render('errors/419', ['title' => 'Session expired'], 'layout');
            exit;
        }
    }
}
