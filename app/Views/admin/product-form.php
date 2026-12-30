<?php
declare(strict_types=1);

use App\Core\Csrf;

$isNew = $product === null;
?>
<section class="page-head admin-head">
    <div>
        <p class="eyebrow">Admin</p>
        <h1><?= $isNew ? 'New product' : 'Edit product' ?></h1>
    </div>
    <nav class="admin-tabs">
        <a href="<?= e(url('admin')) ?>">Overview</a>
        <a class="current" href="<?= e(url('admin/products')) ?>">Products</a>
        <a href="<?= e(url('admin/orders')) ?>">Orders</a>
    </nav>
</section>

<form method="post" action="<?= e(url('admin/product/save')) ?>" class="card form-card wide">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int) ($values['id'] ?? ($product['id'] ?? 0)) ?>">

    <label class="field">
        <span>Name</span>
        <input type="text" name="name" value="<?= e($values['name']) ?>" required>
        <?php if (isset($errors['name'])): ?><em class="error"><?= e($errors['name']) ?></em><?php endif; ?>
    </label>

    <label class="field">
        <span>Description</span>
        <textarea name="description" rows="4"><?= e($values['description']) ?></textarea>
    </label>

    <div class="field-row">
        <label class="field">
            <span>Price (EGP)</span>
            <input type="number" name="price" min="1" step="0.01" value="<?= e($values['price']) ?>" required>
            <?php if (isset($errors['price'])): ?><em class="error"><?= e($errors['price']) ?></em><?php endif; ?>
        </label>

        <label class="field">
            <span>Stock</span>
            <input type="number" name="stock" min="0" step="1" value="<?= e($values['stock']) ?>" required>
            <?php if (isset($errors['stock'])): ?><em class="error"><?= e($errors['stock']) ?></em><?php endif; ?>
        </label>
    </div>

    <label class="field">
        <span>Category</span>
        <select name="category_id">
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= (int) $values['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label class="checkbox">
        <input type="checkbox" name="is_active" value="1" <?= (int) $values['is_active'] === 1 ? 'checked' : '' ?>>
        <span>Visible in the shop</span>
    </label>

    <div class="form-actions">
        <button class="button" type="submit">Save product</button>
        <a class="link" href="<?= e(url('admin/products')) ?>">Cancel</a>
    </div>
</form>
