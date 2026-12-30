<?php
declare(strict_types=1);
?>
<section class="page-head">
    <h1>My orders</h1>
    <p class="muted">Everything you have ordered with this account.</p>
</section>

<?php if ($orders === []): ?>
    <div class="empty">
        <h2>No orders yet</h2>
        <p>Your first order will show up here.</p>
        <a class="button" href="<?= e(url('shop')) ?>">Browse the shop</a>
    </div>
<?php else: ?>
    <div class="card">
        <table class="table">
            <thead><tr><th>Reference</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong><?= e($order['reference']) ?></strong></td>
                    <td><?= e(date('j M Y', strtotime($order['created_at']))) ?></td>
                    <td><?= (int) ($order['item_count'] ?? 0) ?></td>
                    <td><?= e(money($order['total'])) ?></td>
                    <td><span class="pill pill-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
                    <td><a class="link" href="<?= e(url('orders/show', ['id' => $order['id']])) ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
