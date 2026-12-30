<?php
declare(strict_types=1);

/**
 * Application configuration.
 * Every value can be overridden with an environment variable, which keeps
 * local (XAMPP), test and production setups apart without editing code.
 */
return [
    'app' => [
        'name'  => getenv('APP_NAME') ?: 'Souq',
        'debug' => getenv('APP_DEBUG') === '1',
    ],

    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'name' => getenv('DB_NAME') ?: 'souq',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: '',
    ],

    'shop' => [
        'currency'           => 'EGP',
        'per_page'           => 6,
        'flat_shipping'      => 60.00,
        'free_shipping_over' => 2000.00,
    ],
];
