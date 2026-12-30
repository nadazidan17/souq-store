<?php
declare(strict_types=1);

use App\Core\Config;
use App\Core\Database;

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $path = BASE_PATH . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

require BASE_PATH . '/app/Core/helpers.php';

$config = require BASE_PATH . '/config/config.php';
Config::load($config);

date_default_timezone_set('Africa/Cairo');

if (PHP_SAPI !== 'cli' && session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_name('souq_session');
    session_start();
} elseif (PHP_SAPI === 'cli' && session_status() !== PHP_SESSION_ACTIVE) {
    // CLI tools and tests still use the session superglobal for cart state.
    $_SESSION = $_SESSION ?? [];
}

Database::boot($config['db']);
