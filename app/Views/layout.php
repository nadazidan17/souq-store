<?php
declare(strict_types=1);

use App\Core\Auth;
use App\Core\Config;
use App\Models\Cart;

$user = Auth::user();
$cartCount = Cart::count();
$appName = Config::get('app.name', 'Souq');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? $appName) ?> · <?= e($appName) ?></title>
    <meta name="description" content="Souq is a small store built with PHP 8 and MySQL: accounts, catalogue, cart, checkout and an admin area.">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23b4451f'/><text x='16' y='23' font-family='Georgia' font-size='19' fill='white' text-anchor='middle'>S</text></svg>">
</head>
<body>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="<?= e(url('home')) ?>">
            <span class="brand-mark">S</span>
            <span class="brand-name"><?= e($appName) ?></span>
        </a>

        <nav class="nav" aria-label="Main">
            <a href="<?= e(url('shop')) ?>">Shop</a>
            <?php if ($user !== null): ?>
                <a href="<?= e(url('orders')) ?>">Orders</a>
            <?php endif; ?>
            <?php if (Auth::isAdmin()): ?>
                <a href="<?= e(url('admin')) ?>">Admin</a>
            <?php endif; ?>
        </nav>

        <div class="header-actions">
            <a class="cart-link" href="<?= e(url('cart')) ?>">
                <span>Cart</span>
                <span class="cart-count<?= $cartCount === 0 ? ' is-empty' : '' ?>"><?= (int) $cartCount ?></span>
            </a>
            <?php if ($user !== null): ?>
                <span class="who"><?= e($user['name']) ?></span>
                <form method="post" action="<?= e(url('logout')) ?>" class="inline-form">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="link-button">Sign out</button>
                </form>
            <?php else: ?>
                <a class="link-button" href="<?= e(url('login')) ?>">Sign in</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="wrap main">
    <?php foreach (['success' => 'ok', 'error' => 'bad'] as $key => $tone): ?>
        <?php $message = flash($key); ?>
        <?php if ($message !== null): ?>
            <div class="flash flash-<?= e($tone) ?>" role="status"><?= e($message) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="wrap footer-inner">
        <p><strong><?= e($appName) ?></strong> is a small store built with PHP 8, MySQL and no framework.</p>
        <p class="muted">Accounts, catalogue, cart, orders and an admin area, in one codebase.</p>
        <p class="muted small">Built by Nada Zidan.</p>
    </div>
</footer>

<script src="assets/app.js" defer></script>
</body>
</html>
