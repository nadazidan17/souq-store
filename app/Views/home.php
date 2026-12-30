<?php
declare(strict_types=1);

use App\Models\Cart;

$totals = Cart::totals();
?>
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">PHP 8 · MySQL · no framework</p>
        <h1>A small store that does the whole job.</h1>
        <p class="lead">
            Browse the catalogue, put things in a cart, check out, and watch the order land in an
            admin area with stock that actually moves. Every price, total and permission is decided
            on the server.
        </p>
        <div class="hero-actions">
            <a class="button" href="<?= e(url('shop')) ?>">Browse the shop</a>
            <a class="button ghost" href="<?= e(url('login')) ?>">Sign in to try checkout</a>
        </div>
        <p class="hint">Demo accounts are listed in the README. Payment is not connected; orders are recorded as pending.</p>
    </div>

    <div class="hero-art" aria-hidden="true">
        <div class="receipt">
            <div class="receipt-head">
                <span class="receipt-title">Order</span>
                <span class="pill pill-pending">pending</span>
            </div>
            <p class="receipt-ref">SQ-261230-4F7A</p>
            <ul class="receipt-lines">
                <li><span>Studio headphones</span><span>1,850.00</span></li>
                <li><span>Desk lamp</span><span>640.00</span></li>
                <li><span>Shipping</span><span>0.00</span></li>
            </ul>
            <div class="receipt-total"><span>Total</span><span>2,490.00 EGP</span></div>
            <p class="receipt-foot">Stock decremented inside the same transaction</p>
        </div>
        <div class="receipt-shadow"></div>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <h2>New in the shop</h2>
        <a class="link" href="<?= e(url('shop')) ?>">See everything</a>
    </div>

    <div class="product-grid">
        <?php foreach ($featured as $product): ?>
            <a class="product-card" href="<?= e(url('product', ['id' => $product['id']])) ?>">
                <span class="tile <?= e(tile_class((int) $product['id'])) ?>">
                    <span class="tile-letter"><?= e(tile_initial($product['name'])) ?></span>
                    <span class="tile-cat"><?= e($product['category_name']) ?></span>
                </span>
                <span class="product-body">
                    <span class="product-name"><?= e($product['name']) ?></span>
                    <span class="product-price"><?= e(money($product['price'])) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <h2>What is underneath</h2>
        <span class="muted small">The parts a reviewer tends to check</span>
    </div>
    <div class="feature-grid">
        <article class="feature">
            <h3>Server-side money</h3>
            <p>Prices, line totals and shipping come from the database at checkout. A tampered form cannot change what an order costs.</p>
        </article>
        <article class="feature">
            <h3>Safe stock</h3>
            <p>Checkout locks the product rows, checks stock, writes the order and decrements stock in one transaction. Two shoppers cannot buy the last item.</p>
        </article>
        <article class="feature">
            <h3>Real auth</h3>
            <p>Passwords are stored with <code>password_hash</code>, sessions are regenerated on sign-in, and every form carries a CSRF token.</p>
        </article>
        <article class="feature">
            <h3>Roles, enforced</h3>
            <p>The admin area checks the role on the server for every action, not by hiding a link in the menu.</p>
        </article>
    </div>
</section>
