<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/core/bootstrap.php';

use Core\Support\ApiResponse;
use Core\Support\Logger;

$origin = (string) ($_SERVER['HTTP_ORIGIN'] ?? '');
$configuredOrigin = parse_url((string) config('app.base_url', config('app.url', '')), PHP_URL_SCHEME)
    . '://'
    . parse_url((string) config('app.base_url', config('app.url', '')), PHP_URL_HOST)
    . (parse_url((string) config('app.base_url', config('app.url', '')), PHP_URL_PORT) ? ':' . parse_url((string) config('app.base_url', config('app.url', '')), PHP_URL_PORT) : '');

if ($origin !== '' && hash_equals($configuredOrigin, $origin)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
}

header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Content-Type: application/json; charset=utf-8');

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/api', PHP_URL_PATH) ?: '/api';
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/api/index.php');
$basePath = rtrim(str_replace('/index.php', '', $scriptName), '/');
$path = '/' . ltrim(substr($requestUri, strlen($basePath)), '/');
$path = preg_replace('#/+#', '/', $path) ?: '/';
$routes = require __DIR__ . '/routes/public.php';

function api_request_body(): array
{
    $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($contentLength > 1024 * 1024) {
        throw new InvalidArgumentException('Request body is too large.');
    }

    $input = file_get_contents('php://input') ?: '';
    if ($input === '') {
        return $_POST;
    }

    $decoded = json_decode($input, true);
    if (is_array($decoded)) {
        return $decoded;
    }

    parse_str($input, $parsed);
    return is_array($parsed) ? $parsed : [];
}

try {
    $allowedMethods = [];

    foreach ($routes as $route) {
        if ($route['path'] !== $path) {
            continue;
        }

        $allowedMethods[] = $route['method'];

        if ($route['method'] !== $method) {
            continue;
        }

        [$className, $action] = $route['handler'];
        $controller = new $className();
        $controller->{$action}([
            'method' => $method,
            'path' => $path,
            'query' => $_GET,
            'body' => api_request_body(),
        ]);
    }

    if ($allowedMethods !== []) {
        ApiResponse::error('Method not allowed.', 405, ['allowed_methods' => array_values(array_unique($allowedMethods))]);
    }

    ApiResponse::error('Endpoint not found.', 404);
} catch (InvalidArgumentException $exception) {
    $errors = json_decode($exception->getMessage(), true);
    ApiResponse::error(
        is_array($errors) ? 'Validation failed.' : $exception->getMessage(),
        422,
        is_array($errors) ? $errors : []
    );
} catch (Throwable $exception) {
    Logger::error('Public API request failed.', [
        'path' => $path,
        'method' => $method,
        'message' => $exception->getMessage(),
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
    ]);

    ApiResponse::error('Unable to process the API request right now.', 500);
}
