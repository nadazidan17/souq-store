<?php
declare(strict_types=1);

use App\Core\Csrf;
?>
<section class="page-head">
    <h1>Checkout</h1>
    <p class="muted">Delivery details, then the order is written to the database.</p>
</section>

<div class="checkout-layout">
    <form method="post" action="<?= e(url('checkout/place')) ?>" class="card form-card">
        <?= Csrf::field() ?>

        <?php if (isset($errors['checkout'])): ?>
            <div class="flash flash-bad"><?= e($errors['checkout']) ?></div>
        <?php endif; ?>
        <?php if (isset($errors['cart'])): ?>
            <div class="flash flash-bad"><?= e($errors['cart']) ?></div>
        <?php endif; ?>

        <h2>Delivery</h2>

        <label class="field">
            <span>Full name</span>
            <input type="text" name="name" value="<?= e($values['name']) ?>" autocomplete="name">
            <?php if (isset($errors['name'])): ?><em class="error"><?= e($errors['name']) ?></em><?php endif; ?>
        </label>

        <label class="field">
            <span>Phone</span>
            <input type="tel" name="phone" value="<?= e($values['phone']) ?>" placeholder="010 0000 0000" autocomplete="tel">
            <?php if (isset($errors['phone'])): ?><em class="error"><?= e($errors['phone']) ?></em><?php endif; ?>
        </label>

        <label class="field">
            <span>Address</span>
            <textarea name="address" rows="3" placeholder="Street, building, city" autocomplete="street-address"><?= e($values['address']) ?></textarea>
            <?php if (isset($errors['address'])): ?><em class="error"><?= e($errors['address']) ?></em><?php endif; ?>
        </label>

        <p class="muted small">Payment is not connected in this demo. The order is saved as <strong>pending</strong> and stock is reserved.</p>

        <button class="button full" type="submit">Place order · <?= e(money($totals['total'])) ?></button>
    </form>

    <aside class="summary">
        <h2>Your order</h2>
        <ul class="summary-items">
            <?php foreach ($lines as $line): ?>
                <li>
                    <span><?= (int) $line['quantity'] ?> × <?= e($line['product']['name']) ?></span>
                    <span><?= e(money($line['line_total'])) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <dl class="summary-list">
            <div><dt>Subtotal</dt><dd><?= e(money($totals['subtotal'])) ?></dd></div>
            <div><dt>Shipping</dt><dd><?= $totals['shipping'] > 0 ? e(money($totals['shipping'])) : 'Free' ?></dd></div>
            <div class="summary-total"><dt>Total</dt><dd><?= e(money($totals['total'])) ?></dd></div>
        </dl>
    </aside>
</div>
