<?php

namespace App\Models\Admin;

use App\Core\Database;
use App\Core\Rbac;

class AdminDashboardModel extends AdminPageModel
{
    public function rbacOverview(): array
    {
        Rbac::syncCorePermissions();
        $db = Database::connection();

        $counts = [
            'roles' => (int) $db->query('SELECT COUNT(*) FROM roles')->fetchColumn(),
            'permissions' => (int) $db->query('SELECT COUNT(*) FROM permissions')->fetchColumn(),
            'user_roles' => (int) $db->query('SELECT COUNT(*) FROM user_roles')->fetchColumn(),
            'role_permissions' => (int) $db->query('SELECT COUNT(*) FROM role_permissions')->fetchColumn(),
            'user_overrides' => (int) $db->query('SELECT COUNT(*) FROM user_permissions')->fetchColumn(),
        ];

        $adminRole = $db->query("
            SELECT r.id, r.name, r.slug, COUNT(rp.permission_id) AS permission_count
            FROM roles r
            LEFT JOIN role_permissions rp ON rp.role_id = r.id
            WHERE r.slug = 'admin'
            GROUP BY r.id, r.name, r.slug
            LIMIT 1
        ")->fetch() ?: [];

        $roles = $db->query("
            SELECT r.name, r.slug, COUNT(DISTINCT ur.user_id) AS user_count, COUNT(DISTINCT rp.permission_id) AS permission_count
            FROM roles r
            LEFT JOIN user_roles ur ON ur.role_id = r.id
            LEFT JOIN role_permissions rp ON rp.role_id = r.id
            GROUP BY r.id, r.name, r.slug
            ORDER BY r.is_system DESC, r.name ASC
        ")->fetchAll();

        $permissions = $db->query("
            SELECT slug, name, module
            FROM permissions
            ORDER BY module ASC, slug ASC
        ")->fetchAll();

        return [
            'counts' => $counts,
            'admin_role' => $adminRole,
            'roles' => $roles,
            'permissions' => $permissions,
        ];
    }

    public function recentMessages(int $limit = 4): array
    {
        return array_slice($this->repository()->getMessages(), 0, max(1, $limit));
    }

    public function recentProjects(int $limit = 4): array
    {
        return array_slice($this->repository()->getProjects(), 0, max(1, $limit));
    }

    public function notificationsForUser(int $userId): array
    {
        $stats = $this->dashboardStats();

        if ((int) ($stats['unread_messages'] ?? 0) > 0) {
            $this->repository()->seedNotificationForUser(
                $userId,
                'Unread contact messages',
                'The contact inbox has unread conversations that need a response.'
            );
        }

        if ((int) ($stats['draft_projects'] ?? 0) > 0) {
            $this->repository()->seedNotificationForUser(
                $userId,
                'Draft projects pending review',
                'There are unpublished portfolio projects waiting for review.'
            );
        }

        return $this->repository()->getNotificationsForUser($userId);
    }

    public function unreadNotificationCount(int $userId): int
    {
        return $this->repository()->getUnreadNotificationCount($userId);
    }

    public function markNotificationRead(int $notificationId, int $userId): void
    {
        $this->repository()->markNotificationRead($notificationId, $userId);
    }
}
