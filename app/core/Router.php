<?php

namespace App\Core;

use InvalidArgumentException;
use Throwable;

class Router
{
    private array $routes = [];

    public function get(string $path, array $action, array $middleware = []): void
    {
        $this->map('GET', $path, $action, $middleware);
    }

    public function post(string $path, array $action, array $middleware = []): void
    {
        $this->map('POST', $path, $action, $middleware);
    }

    public function map(string $method, string $path, array $action, array $middleware = []): void
    {
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_-]*)\}#', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . rtrim($pattern, '/') . '/?$#';

        $this->routes[$method][] = [
            'pattern' => $pattern,
            'action' => $action,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();

        try {
            foreach ($this->routes[$method] ?? [] as $route) {
                if (!preg_match($route['pattern'], $path, $matches)) {
                    continue;
                }

                foreach ($route['middleware'] as $middlewareClass) {
                    (new $middlewareClass())->handle($request);
                }

                [$controllerClass, $methodName] = $route['action'];
                $params = array_values(array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
                call_user_func_array([new $controllerClass(), $methodName], array_merge([$request], $params));
                return;
            }
        } catch (InvalidArgumentException $exception) {
            if ($request->isApi()) {
                Response::json(false, $exception->getMessage(), null, 422);
            }

            throw $exception;
        } catch (Throwable $exception) {
            if ($request->isApi()) {
                Response::json(false, 'Unable to process the API request right now.', null, 500);
            }

            throw $exception;
        }
        
        http_response_code(404);
        View::render('errors/404', [], $request->isApi() ? null : 'layouts/app');
        
    }
}
