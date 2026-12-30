<?php
declare(strict_types=1);

use App\Core\Csrf;
?>
<section class="page-head admin-head">
    <div>
        <p class="eyebrow">Admin</p>
        <h1>Orders</h1>
    </div>
    <nav class="admin-tabs">
        <a href="<?= e(url('admin')) ?>">Overview</a>
        <a href="<?= e(url('admin/products')) ?>">Products</a>
        <a class="current" href="<?= e(url('admin/orders')) ?>">Orders</a>
    </nav>
</section>

<div class="toolbar">
    <div class="chips">
        <a class="chip<?= $status === '' ? ' current' : '' ?>" href="<?= e(url('admin/orders')) ?>">All</a>
        <?php foreach ($statuses as $option): ?>
            <a class="chip<?= $status === $option ? ' current' : '' ?>" href="<?= e(url('admin/orders', ['status' => $option])) ?>"><?= e(ucfirst($option)) ?></a>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($orders === []): ?>
    <div class="empty"><h2>No orders here</h2><p>When a customer checks out, the order lands in this list.</p></div>
<?php else: ?>
    <div class="card">
        <table class="table">
            <thead><tr><th>Reference</th><th>Customer</th><th>Items</th><th>Total</th><th>Placed</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong><?= e($order['reference']) ?></strong></td>
                    <td>
                        <?= e($order['customer_name']) ?>
                        <span class="muted small block"><?= e($order['customer_email']) ?></span>
                    </td>
                    <td><?= (int) $order['item_count'] ?></td>
                    <td><?= e(money($order['total'])) ?></td>
                    <td><?= e(date('j M, H:i', strtotime($order['created_at']))) ?></td>
                    <td>
                        <form method="post" action="<?= e(url('admin/order/status')) ?>" class="inline-form">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                            <select name="status" onchange="this.form.submit()" aria-label="Order status">
                                <?php foreach ($statuses as $option): ?>
                                    <option value="<?= e($option) ?>" <?= $order['status'] === $option ? 'selected' : '' ?>><?= e(ucfirst($option)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button class="link-button small" type="submit">Save</button></noscript>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
