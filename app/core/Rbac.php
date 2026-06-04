<?php

namespace App\Core;

use PDO;
use Throwable;

class Rbac
{
    public static function corePermissions(): array
    {
        return [
            ['name' => 'Access Admin Panel', 'slug' => 'access_admin_panel', 'module' => 'Core', 'description' => 'Allows access to the admin panel.'],
            ['name' => 'Manage Dashboard', 'slug' => 'manage_dashboard', 'module' => 'Dashboard', 'description' => 'View dashboard metrics and notifications.'],
            ['name' => 'Manage Projects', 'slug' => 'manage_projects', 'module' => 'Projects', 'description' => 'Create, update, publish, and delete projects.'],
            ['name' => 'Manage Blog', 'slug' => 'manage_blog', 'module' => 'Blog', 'description' => 'Create, update, publish, and delete blog posts.'],
            ['name' => 'Manage Messages', 'slug' => 'manage_messages', 'module' => 'Messages', 'description' => 'Read, update, and delete contact messages.'],
            ['name' => 'Manage Skills', 'slug' => 'manage_skills', 'module' => 'Skills', 'description' => 'Create, update, and delete skills.'],
            ['name' => 'Manage Testimonials', 'slug' => 'manage_testimonials', 'module' => 'Testimonials', 'description' => 'Moderate and publish testimonials.'],
            ['name' => 'Manage Settings', 'slug' => 'manage_settings', 'module' => 'Settings', 'description' => 'Update system settings and manage backups.'],
            ['name' => 'Manage Products', 'slug' => 'manage_products', 'module' => 'Products', 'description' => 'Create, update, and delete products through the API.'],
            ['name' => 'Manage Users', 'slug' => 'manage_users', 'module' => 'UserManagement', 'description' => 'Create, update, delete, and assign users.'],
            ['name' => 'Manage Roles', 'slug' => 'manage_roles', 'module' => 'RoleManagement', 'description' => 'Create, update, delete, and assign roles.'],
            ['name' => 'Manage Permissions', 'slug' => 'manage_permissions', 'module' => 'PermissionManagement', 'description' => 'Create, update, and delete permissions.'],
        ];
    }

    public static function corePermissionSlugs(): array
    {
        return array_column(self::corePermissions(), 'slug');
    }

    public static function syncCorePermissions(): void
    {
        $db = Database::connection();
        $permission = $db->prepare("
            INSERT INTO permissions (name, slug, module, description, created_at, updated_at)
            VALUES (:name, :slug, :module, :description, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                name = VALUES(name),
                module = VALUES(module),
                description = VALUES(description),
                updated_at = NOW()
        ");

        foreach (self::corePermissions() as $item) {
            $permission->execute($item);
        }

        $role = $db->prepare("
            INSERT INTO role_permissions (role_id, permission_id)
            SELECT r.id, p.id
            FROM roles r
            INNER JOIN permissions p ON p.slug = :permission
            WHERE r.slug = 'admin'
            ON DUPLICATE KEY UPDATE role_id = role_id
        ");

        foreach (self::corePermissionSlugs() as $slug) {
            $role->execute(['permission' => $slug]);
        }
    }

    public static function hasPermission(int $userId, string $permissionSlug): bool
    {
        $permissionSlug = trim($permissionSlug);
        if ($userId <= 0 || $permissionSlug === '') {
            return false;
        }

        try {
            $db = Database::connection();

            if (!self::tablesExist($db)) {
                return false;
            }

            if (self::hasDirectOverride($db, $userId, $permissionSlug, false)) {
                return false;
            }

            if (self::hasDirectOverride($db, $userId, $permissionSlug, true)) {
                return true;
            }

            $statement = $db->prepare("
                SELECT 1
                FROM user_roles ur
                INNER JOIN role_permissions rp ON rp.role_id = ur.role_id
                INNER JOIN permissions p ON p.id = rp.permission_id
                WHERE ur.user_id = :user_id
                  AND p.slug = :permission
                LIMIT 1
            ");
            $statement->execute([
                'user_id' => $userId,
                'permission' => $permissionSlug,
            ]);

            return (bool) $statement->fetchColumn();
        } catch (Throwable) {
            return false;
        }
    }

    public static function requirePermission(string $permissionSlug, bool $json = false): array
    {
        $user = Auth::user();
        if (!$user) {
            if ($json) {
                Response::json(false, 'Unauthorized.', null, 401);
            }

            Response::redirect(app_url('admin-panel/login'));
        }

        if (!self::hasPermission((int) ($user['id'] ?? 0), $permissionSlug)) {
            if ($json) {
                Response::json(false, 'Forbidden.', null, 403);
            }

            Response::redirect(app_url());
        }

        return $user;
    }

    private static function hasDirectOverride(PDO $db, int $userId, string $permissionSlug, bool $allowed): bool
    {
        $statement = $db->prepare("
            SELECT 1
            FROM user_permissions up
            INNER JOIN permissions p ON p.id = up.permission_id
            WHERE up.user_id = :user_id
              AND p.slug = :permission
              AND up.is_allowed = :is_allowed
            LIMIT 1
        ");
        $statement->execute([
            'user_id' => $userId,
            'permission' => $permissionSlug,
            'is_allowed' => $allowed ? 1 : 0,
        ]);

        return (bool) $statement->fetchColumn();
    }

    private static function tablesExist(PDO $db): bool
    {
        foreach (['roles', 'permissions', 'user_roles', 'role_permissions', 'user_permissions'] as $table) {
            $statement = $db->query('SHOW TABLES LIKE ' . $db->quote($table));
            if (!$statement || !$statement->fetchColumn()) {
                return false;
            }
        }

        return true;
    }
}
