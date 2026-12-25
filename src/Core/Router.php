<?php

declare(strict_types=1);

namespace App\Core;

use Closure;

final class Router
{
    /** @var array<int, array{method: string, pattern: string, handler: Closure}> */
    private array $routes = [];

    public function get(string $path, Closure $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, Closure $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function dispatch(string $method, string $path): string
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $path, $matches) === 1) {
                array_shift($matches);

                return ($route['handler'])(...array_map('intval', $matches));
            }
        }

        throw new NotFoundException("Nema rute za $method $path");
    }

    private function add(string $method, string $path, Closure $handler): void
    {
        $pattern = '#^' . str_replace('{id}', '(\d+)', $path) . '$#';

        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
        ];
    }
}