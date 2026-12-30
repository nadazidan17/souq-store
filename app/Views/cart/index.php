<?php
declare(strict_types=1);

use App\Core\Csrf;
?>
<section class="page-head">
    <h1>Your cart</h1>
    <p class="muted"><?= count($lines) ?> <?= count($lines) === 1 ? 'item' : 'items' ?></p>
</section>

<?php if ($lines === []): ?>
    <div class="empty">
        <h2>Your cart is empty</h2>
        <p>Everything in the shop is a click away.</p>
        <a class="button" href="<?= e(url('shop')) ?>">Go to the shop</a>
    </div>
<?php else: ?>
    <div class="cart-layout">
        <form method="post" action="<?= e(url('cart/update')) ?>" class="cart-table">
            <?= Csrf::field() ?>
            <div class="cart-row cart-head">
                <span>Item</span><span>Price</span><span>Qty</span><span>Total</span><span></span>
            </div>

            <?php foreach ($lines as $line): ?>
                <?php $product = $line['product']; ?>
                <div class="cart-row">
                    <span class="cart-item">
                        <span class="tile tiny <?= e(tile_class((int) $product['id'])) ?>">
                            <span class="tile-letter"><?= e(tile_initial($product['name'])) ?></span>
                        </span>
                        <span>
                            <a class="cart-name" href="<?= e(url('product', ['id' => $product['id']])) ?>"><?= e($product['name']) ?></a>
                            <span class="muted small"><?= e($product['category_name']) ?></span>
                        </span>
                    </span>
                    <span data-label="Price"><?= e(money($line['unit_price'])) ?></span>
                    <span data-label="Qty">
                        <input class="qty-input" type="number" name="quantity[<?= (int) $product['id'] ?>]"
                               value="<?= (int) $line['quantity'] ?>" min="0" max="<?= (int) $product['stock'] ?>">
                    </span>
                    <span data-label="Total"><?= e(money($line['line_total'])) ?></span>
                    <span class="cart-remove">
                        <button class="link-button small muted" type="submit" name="remove" value="<?= (int) $product['id'] ?>">Remove</button>
                    </span>
                </div>
            <?php endforeach; ?>

            <div class="cart-actions">
                <button class="button small ghost" type="submit">Update cart</button>
                <a class="link" href="<?= e(url('shop')) ?>">Keep shopping</a>
            </div>
        </form>

        <aside class="summary">
            <h2>Summary</h2>
            <dl class="summary-list">
                <div><dt>Subtotal</dt><dd><?= e(money($totals['subtotal'])) ?></dd></div>
                <div>
                    <dt>Shipping</dt>
                    <dd><?= $totals['shipping'] > 0 ? e(money($totals['shipping'])) : 'Free' ?></dd>
                </div>
                <div class="summary-total"><dt>Total</dt><dd><?= e(money($totals['total'])) ?></dd></div>
            </dl>
            <a class="button full" href="<?= e(url('checkout')) ?>">Checkout</a>
            <p class="muted small">Free delivery on orders over 2,000 EGP.</p>
        </aside>
    </div>
<?php endif; ?>
