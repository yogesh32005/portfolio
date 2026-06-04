<?php

declare(strict_types=1);

namespace Core\Support;

final class ApiResponse
{
    public static function send(bool $success, string $message, mixed $data = null, int $status = 200, array $errors = []): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data,
            'errors' => $errors,
            'timestamp' => gmdate('c'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        exit;
    }

    public static function success(string $message, mixed $data = null, int $status = 200): never
    {
        self::send(true, $message, $data, $status);
    }

    public static function error(string $message, int $status = 500, array $errors = []): never
    {
        self::send(false, $message, null, $status, $errors);
    }
}
