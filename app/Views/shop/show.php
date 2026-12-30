<?php
declare(strict_types=1);

use App\Core\Csrf;
?>
<nav class="breadcrumb"><a href="<?= e(url('shop')) ?>">Shop</a> <span>/</span> <span><?= e($product['name']) ?></span></nav>

<div class="product-detail">
    <div class="tile large <?= e(tile_class((int) $product['id'])) ?>">
        <span class="tile-letter"><?= e(tile_initial($product['name'])) ?></span>
        <span class="tile-cat"><?= e($product['category_name']) ?></span>
    </div>

    <div class="product-info">
        <p class="eyebrow"><?= e($product['category_name']) ?></p>
        <h1><?= e($product['name']) ?></h1>
        <p class="price big"><?= e(money($product['price'])) ?></p>
        <p class="stock <?= (int) $product['stock'] < 5 ? 'low' : '' ?>">
            <?= (int) $product['stock'] > 0 ? (int) $product['stock'] . ' in stock' : 'Out of stock' ?>
        </p>
        <p class="description"><?= nl2br(e($product['description'])) ?></p>

        <?php if ((int) $product['stock'] > 0): ?>
            <form method="post" action="<?= e(url('cart/add')) ?>" class="add-form">
                <?= Csrf::field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <label class="qty">
                    <span>Quantity</span>
                    <input type="number" name="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>">
                </label>
                <button class="button" type="submit">Add to cart</button>
            </form>
        <?php else: ?>
            <p class="muted">This product is out of stock right now.</p>
        <?php endif; ?>
    </div>
</div>

<?php if ($related !== []): ?>
    <section class="section">
        <div class="section-head"><h2>Others in the shop</h2></div>
        <div class="product-grid">
            <?php foreach (array_slice($related, 0, 3) as $item): ?>
                <a class="product-card" href="<?= e(url('product', ['id' => $item['id']])) ?>">
                    <span class="tile <?= e(tile_class((int) $item['id'])) ?>">
                        <span class="tile-letter"><?= e(tile_initial($item['name'])) ?></span>
                        <span class="tile-cat"><?= e($item['category_name']) ?></span>
                    </span>
                    <span class="product-body">
                        <span class="product-name"><?= e($item['name']) ?></span>
                        <span class="product-price"><?= e(money($item['price'])) ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
