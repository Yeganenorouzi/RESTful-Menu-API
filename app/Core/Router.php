<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function dispatch(Request $request, Response $response): void
    {
        $method = $request->method();
        $path = $this->normalize($request->path());

        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            $response->json(['error' => 'Not Found'], 404);
            return;
        }

        try {
            $handler($request, $response);
        } catch (\Throwable $e) {
            $response->json([
                'error' => 'Server Error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function normalize(string $path): string
    {
        $trimmed = '/' . trim($path, '/');
        return $trimmed === '//' ? '/' : $trimmed;
    }
}

