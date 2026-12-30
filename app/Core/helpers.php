<?php
declare(strict_types=1);

use App\Core\Config;

/** Escape a value for HTML output. Every dynamic string in a view goes through this. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build an internal URL. Routing is a query string so it works on any PHP host. */
function url(string $route = '', array $params = []): string
{
    $params = array_filter($params, static fn ($v) => $v !== null && $v !== '');
    if ($route !== '') {
        $params = ['r' => $route] + $params;
    }
    $query = http_build_query($params);

    return 'index.php' . ($query !== '' ? '?' . $query : '');
}

function redirect(string $route, array $params = []): never
{
    header('Location: ' . url($route, $params));
    exit;
}

function money(float|string $amount): string
{
    return number_format((float) $amount, 2) . ' ' . Config::get('shop.currency', 'EGP');
}

/** Amount without the currency word, for narrow table columns. */
function money_plain(float|string $amount): string
{
    return number_format((float) $amount, 2);
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);

    return $value;
}

function request_is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function input(string $key, mixed $default = ''): mixed
{
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;

    return is_string($value) ? trim($value) : $value;
}

/** Deterministic gradient class for a product tile (no images needed). */
function tile_class(int $id): string
{
    $tiles = ['tile-a', 'tile-b', 'tile-c', 'tile-d', 'tile-e', 'tile-f'];

    return $tiles[$id % count($tiles)];
}

/** First letter of a product name, used inside the tile. */
function tile_initial(string $name): string
{
    return mb_strtoupper(mb_substr(trim($name), 0, 1));
}

/** Small readable id for orders: SQ-261230-4F7A */
function order_reference(): string
{
    return 'SQ-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
}
