<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<string, callable|array>> */
    private array $routes = [];

    public function get(string $route, callable|array $handler): void
    {
        $this->routes['GET'][$route] = $handler;
    }

    public function post(string $route, callable|array $handler): void
    {
        $this->routes['POST'][$route] = $handler;
    }

    public function dispatch(string $method, string $route): void
    {
        $handler = $this->routes[$method][$route] ?? null;

        if ($handler === null) {
            $other = $this->routes[$method === 'POST' ? 'GET' : 'POST'][$route] ?? null;
            http_response_code($other === null ? 404 : 405);
            View::render('errors/404', ['title' => 'Not found']);
            return;
        }

        if (is_array($handler)) {
            [$class, $action] = $handler;
            $handler = [new $class(), $action];
        }

        $handler();
    }
}
