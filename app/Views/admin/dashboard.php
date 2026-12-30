<?php
declare(strict_types=1);
?>
<section class="page-head admin-head">
    <div>
        <p class="eyebrow">Admin</p>
        <h1>Dashboard</h1>
    </div>
    <nav class="admin-tabs">
        <a class="current" href="<?= e(url('admin')) ?>">Overview</a>
        <a href="<?= e(url('admin/products')) ?>">Products</a>
        <a href="<?= e(url('admin/orders')) ?>">Orders</a>
    </nav>
</section>

<div class="stat-grid">
    <div class="stat"><span class="stat-label">Orders</span><span class="stat-value"><?= (int) $stats['orders'] ?></span></div>
    <div class="stat"><span class="stat-label">Pending</span><span class="stat-value"><?= (int) $stats['pending'] ?></span></div>
    <div class="stat"><span class="stat-label">Revenue</span><span class="stat-value"><?= e(money($stats['revenue'])) ?></span></div>
    <div class="stat"><span class="stat-label">Live products</span><span class="stat-value"><?= (int) $stats['products'] ?></span></div>
</div>

<section class="section">
    <div class="section-head">
        <h2>Latest orders</h2>
        <a class="link" href="<?= e(url('admin/orders')) ?>">All orders</a>
    </div>

    <?php if ($recent === []): ?>
        <p class="muted">No orders yet.</p>
    <?php else: ?>
        <div class="card">
            <table class="table">
                <thead><tr><th>Reference</th><th>Customer</th><th>Total</th><th>Status</th><th>Placed</th></tr></thead>
                <tbody>
                <?php foreach ($recent as $order): ?>
                    <tr>
                        <td><strong><?= e($order['reference']) ?></strong></td>
                        <td><?= e($order['customer_name']) ?></td>
                        <td><?= e(money($order['total'])) ?></td>
                        <td><span class="pill pill-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
                        <td><?= e(date('j M, H:i', strtotime($order['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="section">
    <div class="section-head">
        <h2>Low stock</h2>
        <a class="link" href="<?= e(url('admin/products')) ?>">Manage products</a>
    </div>
    <?php if ($lowStock === []): ?>
        <p class="muted">Every product has five or more in stock.</p>
    <?php else: ?>
        <ul class="plain-list">
            <?php foreach ($lowStock as $product): ?>
                <li>
                    <a class="link" href="<?= e(url('admin/product', ['id' => $product['id']])) ?>"><?= e($product['name']) ?></a>
                    <span class="muted small"><?= (int) $product['stock'] ?> left</span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
