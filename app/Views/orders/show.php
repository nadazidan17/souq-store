<?php
declare(strict_types=1);
?>
<nav class="breadcrumb"><a href="<?= e(url('orders')) ?>">My orders</a> <span>/</span> <span><?= e($order['reference']) ?></span></nav>

<div class="card order-card">
    <div class="order-head">
        <div>
            <h1>Order <?= e($order['reference']) ?></h1>
            <p class="muted small">Placed <?= e(date('j M Y, H:i', strtotime($order['created_at']))) ?></p>
        </div>
        <span class="pill pill-<?= e($order['status']) ?>"><?= e($order['status']) ?></span>
    </div>

    <table class="table">
        <thead><tr><th>Item</th><th>Unit</th><th>Qty</th><th>Total</th></tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item['product_name']) ?></td>
                <td><?= e(money_plain($item['unit_price'])) ?></td>
                <td><?= (int) $item['quantity'] ?></td>
                <td><?= e(money($item['line_total'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><th colspan="3">Subtotal</th><td><?= e(money($order['subtotal'])) ?></td></tr>
            <tr><th colspan="3">Shipping</th><td><?= (float) $order['shipping'] > 0 ? e(money($order['shipping'])) : 'Free' ?></td></tr>
            <tr class="grand"><th colspan="3">Total</th><td><?= e(money($order['total'])) ?></td></tr>
        </tfoot>
    </table>

    <div class="order-meta">
        <div>
            <h3>Delivering to</h3>
            <p><?= e($order['ship_name']) ?><br><?= e($order['ship_phone']) ?><br><?= nl2br(e($order['ship_address'])) ?></p>
        </div>
    </div>
</div>
