<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

use App\Core\Rbac;

if (!function_exists('hasPermission')) {
    function hasPermission(int $userId, string $permissionSlug): bool
    {
        return Rbac::hasPermission($userId, $permissionSlug);
    }
}

if (!function_exists('require_admin_permission')) {
    function require_admin_permission(string $permissionSlug): array
    {
        return Rbac::requirePermission($permissionSlug);
    }
}
