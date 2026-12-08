<?php

declare(strict_types=1);

namespace App\Presentation\Http;

use App\Presentation\Http\Response\JsonResponse;

final readonly class Router
{
    public function __construct(private array $routes) {}

    /**
     * @throws \JsonException
     */
    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (preg_match($route['pattern'], $path, $matches)) {
                $args = array_map(static fn ($arg) => urldecode($arg), array_slice($matches, 1));

                $response = $route['handler'](...$args);
                $response->send();

                return;
            }
        }
        $response = new JsonResponse(['error' => 'Not found'], 404);
        $response->send();
    }
}
