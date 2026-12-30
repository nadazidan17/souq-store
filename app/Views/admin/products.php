<?php
declare(strict_types=1);

use App\Core\Csrf;
?>
<section class="page-head admin-head">
    <div>
        <p class="eyebrow">Admin</p>
        <h1>Products</h1>
    </div>
    <nav class="admin-tabs">
        <a href="<?= e(url('admin')) ?>">Overview</a>
        <a class="current" href="<?= e(url('admin/products')) ?>">Products</a>
        <a href="<?= e(url('admin/orders')) ?>">Orders</a>
    </nav>
</section>

<div class="toolbar">
    <a class="button small" href="<?= e(url('admin/product')) ?>">New product</a>
    <span class="muted small"><?= count($products) ?> products in total</span>
</div>

<div class="card">
    <table class="table">
        <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Visible</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><a class="link" href="<?= e(url('admin/product', ['id' => $product['id']])) ?>"><?= e($product['name']) ?></a></td>
                <td><?= e($product['category_name']) ?></td>
                <td><?= e(money($product['price'])) ?></td>
                <td class="<?= (int) $product['stock'] < 5 ? 'low' : '' ?>"><?= (int) $product['stock'] ?></td>
                <td><?= (int) $product['is_active'] === 1 ? 'Yes' : 'No' ?></td>
                <td class="row-actions">
                    <a class="link small" href="<?= e(url('admin/product', ['id' => $product['id']])) ?>">Edit</a>
                    <?php if ((int) $product['is_active'] === 1): ?>
                        <form method="post" action="<?= e(url('admin/product/delete')) ?>" class="inline-form" data-confirm="Hide this product from the shop?">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                            <button class="link-button small" type="submit">Hide</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
