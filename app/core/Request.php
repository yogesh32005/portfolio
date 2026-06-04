<?php

namespace App\Core;

class Request
{
    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    // public function path(): string
    // {
    //     $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    //     $basePath = (string) config('app.base_path', '');
    //     $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    //     $scriptName = $scriptName === '.' ? '' : rtrim($scriptName, '/');

    //     foreach (array_unique(array_filter([$basePath, $scriptName])) as $prefix) {
    //         if ($prefix !== '/' && str_starts_with($uri, $prefix)) {
    //             $uri = substr($uri, strlen($prefix));
    //             break;
    //         }
    //     }

    //     $normalized = '/' . trim($uri, '/');
    //     return $normalized === '//' ? '/' : $normalized;
    // }

    public function path(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // remove base folder
        $base = '/my-portfolio';

        if (strpos($uri, $base) === 0) {
            $uri = substr($uri, strlen($base));
        }

        return $uri === '' ? '/' : $uri;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        $body = $this->all();
        return $body[$key] ?? $default;
    }

    public function cookie(string $key, mixed $default = null): mixed
    {
        return $_COOKIE[$key] ?? $default;
    }

    public function header(string $key, mixed $default = null): mixed
    {
        $serverKey = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return $_SERVER[$serverKey] ?? $default;
    }

    public function all(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (str_contains($contentType, 'application/json')) {
            $data = json_decode(file_get_contents('php://input') ?: '[]', true);
            return is_array($data) ? $data : [];
        }

        return array_merge($_GET, $_POST);
    }

    public function only(array $keys): array
    {
        $data = $this->all();
        return array_intersect_key($data, array_flip($keys));
    }

    public function isApi(): bool
    {
        return str_starts_with($this->path(), '/api/');
    }
}
