<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use App\Core\Auth;
use App\Core\Flash;
use App\Core\Rbac;
use App\Core\Request;
use App\Models\PortfolioRepository;

if (!function_exists('admin_repository')) {
    function admin_repository(): PortfolioRepository
    {
        return portfolio_repository();
    }
}

if (!function_exists('admin_current_user')) {
    function admin_current_user(): ?array
    {
        $user = Auth::user();
        if (!$user || !Rbac::hasPermission((int) ($user['id'] ?? 0), 'access_admin_panel')) {
            return null;
        }

        return $user;
    }
}

if (!function_exists('require_admin_auth')) {
    function require_admin_auth(): array
    {
        $user = admin_current_user();
        if (!$user) {
            header('Location: ' . app_url('admin-panel/auth/login.php'), true, 302);
            exit;
        }

        return $user;
    }
}

if (!function_exists('admin_flash')) {
    function admin_flash(): mixed
    {
        return Flash::get('admin_flash');
    }
}

if (!function_exists('admin_json')) {
    function admin_json(bool $success, string $message, array $payload = [], int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message,
        ], $payload), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

if (!function_exists('admin_require_post')) {
    function admin_require_post(): void
    {
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            admin_json(false, 'Method not allowed.', [], 405);
        }
    }
}

if (!function_exists('admin_request')) {
    function admin_request(): Request
    {
        return new Request();
    }
}
