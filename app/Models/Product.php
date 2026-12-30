<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Config;
use App\Core\Database;

final class Product
{
    public static function find(int $id): ?array
    {
        return Database::one(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
               FROM products p JOIN categories c ON c.id = p.category_id
              WHERE p.id = ? LIMIT 1',
            [$id]
        );
    }

    /** @param int[] $ids */
    public static function findMany(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if ($ids === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = Database::all(
            "SELECT p.*, c.name AS category_name
               FROM products p JOIN categories c ON c.id = p.category_id
              WHERE p.id IN ($placeholders)",
            $ids
        );

        $keyed = [];
        foreach ($rows as $row) {
            $keyed[(int) $row['id']] = $row;
        }

        return $keyed;
    }

    /**
     * One page of the catalogue plus the total count, so the view can build
     * pagination without a second query.
     *
     * @return array{items: array, total: int, pages: int, page: int}
     */
    public static function paginate(array $filters, int $page = 1, ?int $perPage = null): array
    {
        $perPage = $perPage ?? (int) Config::get('shop.per_page', 6);
        $where = ['p.is_active = 1'];
        $params = [];

        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }

        $category = trim((string) ($filters['category'] ?? ''));
        if ($category !== '') {
            $where[] = 'c.slug = ?';
            $params[] = $category;
        }

        if (isset($filters['min']) && $filters['min'] !== '' && is_numeric($filters['min'])) {
            $where[] = 'p.price >= ?';
            $params[] = (float) $filters['min'];
        }

        if (isset($filters['max']) && $filters['max'] !== '' && is_numeric($filters['max'])) {
            $where[] = 'p.price <= ?';
            $params[] = (float) $filters['max'];
        }

        $whereSql = 'WHERE ' . implode(' AND ', $where);

        $total = (int) Database::value(
            "SELECT COUNT(*) FROM products p JOIN categories c ON c.id = p.category_id $whereSql",
            $params
        );

        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $offset = ($page - 1) * $perPage;

        $orderBy = match ($filters['sort'] ?? 'newest') {
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'name'       => 'p.name ASC',
            default      => 'p.created_at DESC, p.id DESC',
        };

        // LIMIT/OFFSET are cast to int before they reach the SQL string.
        $items = Database::all(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
               FROM products p JOIN categories c ON c.id = p.category_id
               $whereSql
              ORDER BY $orderBy
              LIMIT " . (int) $perPage . ' OFFSET ' . (int) $offset,
            $params
        );

        return ['items' => $items, 'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    public static function featured(int $limit = 4): array
    {
        return Database::all(
            'SELECT p.*, c.name AS category_name
               FROM products p JOIN categories c ON c.id = p.category_id
              WHERE p.is_active = 1
              ORDER BY p.id ASC
              LIMIT ' . (int) $limit
        );
    }

    /** A few other products, same category first. */
    public static function others(int $excludeId, int $limit = 3): array
    {
        return Database::all(
            'SELECT p.*, c.name AS category_name
               FROM products p JOIN categories c ON c.id = p.category_id
              WHERE p.is_active = 1 AND p.id <> ?
              ORDER BY (p.category_id = (SELECT category_id FROM products WHERE id = ?)) DESC, p.id ASC
              LIMIT ' . (int) $limit,
            [$excludeId, $excludeId]
        );
    }

    public static function adminAll(): array
    {
        return Database::all(
            'SELECT p.*, c.name AS category_name
               FROM products p JOIN categories c ON c.id = p.category_id
              ORDER BY p.id DESC'
        );
    }

    public static function save(?int $id, array $data): int
    {
        $fields = [
            'category_id' => (int) $data['category_id'],
            'name'        => trim((string) $data['name']),
            'description' => trim((string) $data['description']),
            'price'       => number_format((float) $data['price'], 2, '.', ''),
            'stock'       => (int) $data['stock'],
            'is_active'   => !empty($data['is_active']) ? 1 : 0,
        ];

        if ($id === null) {
            Database::run(
                'INSERT INTO products (category_id, name, description, price, stock, is_active)
                 VALUES (?, ?, ?, ?, ?, ?)',
                array_values($fields)
            );

            return (int) Database::pdo()->lastInsertId();
        }

        Database::run(
            'UPDATE products
                SET category_id = ?, name = ?, description = ?, price = ?, stock = ?, is_active = ?
              WHERE id = ?',
            [...array_values($fields), $id]
        );

        return $id;
    }

    public static function deactivate(int $id): void
    {
        Database::run('UPDATE products SET is_active = 0 WHERE id = ?', [$id]);
    }
}
