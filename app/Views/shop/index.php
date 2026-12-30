<?php
declare(strict_types=1);

$items = $result['items'];
$page = $result['page'];
$pages = $result['pages'];

$queryFor = static function (array $overrides) use ($filters): array {
    $params = array_filter([
        'q'        => $filters['q'],
        'category' => $filters['category'],
        'min'      => $filters['min'],
        'max'      => $filters['max'],
        'sort'     => $filters['sort'] !== 'newest' ? $filters['sort'] : '',
    ], static fn ($v) => $v !== '');

    return array_merge($params, $overrides);
};
?>
<section class="page-head">
    <h1>Shop</h1>
    <p class="muted"><?= (int) $result['total'] ?> products<?= $filters['q'] !== '' ? ' matching "' . e($filters['q']) . '"' : '' ?></p>
</section>

<div class="shop-layout">
    <form class="filters" method="get" action="index.php">
        <input type="hidden" name="r" value="shop">

        <label class="field">
            <span>Search</span>
            <input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="headphones, lamp…">
        </label>

        <label class="field">
            <span>Category</span>
            <select name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['slug']) ?>" <?= $filters['category'] === $category['slug'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <div class="field-row">
            <label class="field">
                <span>Min price</span>
                <input type="number" name="min" min="0" step="10" value="<?= e($filters['min']) ?>" placeholder="0">
            </label>
            <label class="field">
                <span>Max price</span>
                <input type="number" name="max" min="0" step="10" value="<?= e($filters['max']) ?>" placeholder="5000">
            </label>
        </div>

        <label class="field">
            <span>Sort by</span>
            <select name="sort">
                <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest</option>
                <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Price: low to high</option>
                <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Price: high to low</option>
                <option value="name" <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>Name</option>
            </select>
        </label>

        <div class="filter-actions">
            <button class="button small" type="submit">Apply</button>
            <a class="link" href="<?= e(url('shop')) ?>">Reset</a>
        </div>
    </form>

    <div class="shop-results">
        <?php if ($items === []): ?>
            <div class="empty">
                <h2>Nothing matches yet</h2>
                <p>Try a wider price range or a different word.</p>
                <a class="button ghost" href="<?= e(url('shop')) ?>">Clear filters</a>
            </div>
        <?php else: ?>
            <div class="product-grid wide">
                <?php foreach ($items as $product): ?>
                    <a class="product-card" href="<?= e(url('product', ['id' => $product['id']])) ?>">
                        <span class="tile <?= e(tile_class((int) $product['id'])) ?>">
                            <span class="tile-letter"><?= e(tile_initial($product['name'])) ?></span>
                            <span class="tile-cat"><?= e($product['category_name']) ?></span>
                        </span>
                        <span class="product-body">
                            <span class="product-name"><?= e($product['name']) ?></span>
                            <span class="product-price"><?= e(money($product['price'])) ?></span>
                            <span class="stock <?= (int) $product['stock'] < 5 ? 'low' : '' ?>">
                                <?= (int) $product['stock'] > 0 ? (int) $product['stock'] . ' in stock' : 'Out of stock' ?>
                            </span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if ($pages > 1): ?>
                <nav class="pager" aria-label="Pagination">
                    <?php if ($page > 1): ?>
                        <a class="pager-link" href="<?= e(url('shop', $queryFor(['page' => $page - 1]))) ?>">← Previous</a>
                    <?php else: ?>
                        <span class="pager-link disabled">← Previous</span>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <a class="pager-num<?= $i === $page ? ' current' : '' ?>" href="<?= e(url('shop', $queryFor(['page' => $i]))) ?>"><?= $i ?></a>
                    <?php endfor; ?>

                    <?php if ($page < $pages): ?>
                        <a class="pager-link" href="<?= e(url('shop', $queryFor(['page' => $page + 1]))) ?>">Next →</a>
                    <?php else: ?>
                        <span class="pager-link disabled">Next →</span>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
