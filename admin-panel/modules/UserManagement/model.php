<?php

declare(strict_types=1);

class UserManagementModel
{
    public function __construct(private PDO $db)
    {
    }

    public function users(): array
    {
        $users = $this->db->query("
            SELECT id, username, email, full_name, is_active, avatar_url, last_login, created_at
            FROM users
            ORDER BY created_at DESC, id DESC
        ")->fetchAll();

        foreach ($users as &$user) {
            $user['roles'] = $this->rolesForUser((int) $user['id']);
            $user['permission_overrides'] = $this->permissionOverridesForUser((int) $user['id']);
        }

        return $users;
    }

    public function roles(): array
    {
        return $this->db->query('SELECT id, name, slug FROM roles ORDER BY name ASC')->fetchAll();
    }

    public function permissions(): array
    {
        return $this->db->query('SELECT id, name, slug, module FROM permissions ORDER BY module ASC, name ASC')->fetchAll();
    }

    public function findUser(int $userId): ?array
    {
        $statement = $this->db->prepare('SELECT id, username, email, full_name, is_active, avatar_url, last_login, created_at FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $userId]);
        $user = $statement->fetch() ?: null;

        if ($user) {
            $user['role_ids'] = array_map('intval', array_column($this->rolesForUser($userId), 'id'));
            $user['allowed_permission_ids'] = [];
            $user['denied_permission_ids'] = [];

            foreach ($this->permissionOverridesForUser($userId) as $override) {
                if ((int) $override['is_allowed'] === 1) {
                    $user['allowed_permission_ids'][] = (int) $override['id'];
                } else {
                    $user['denied_permission_ids'][] = (int) $override['id'];
                }
            }
        }

        return $user;
    }

    public function syncAssignments(int $userId, array $payload): void
    {
        if (!$this->findUser($userId)) {
            throw new InvalidArgumentException('User not found.');
        }

        $this->db->beginTransaction();

        try {
            $this->syncRoles($userId, $payload['role_ids'] ?? []);
            $this->syncPermissionOverrides(
                $userId,
                $payload['allow_permission_ids'] ?? [],
                $payload['deny_permission_ids'] ?? []
            );
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $exception;
        }
    }

    private function rolesForUser(int $userId): array
    {
        $statement = $this->db->prepare("
            SELECT r.id, r.name, r.slug
            FROM user_roles ur
            INNER JOIN roles r ON r.id = ur.role_id
            WHERE ur.user_id = :user_id
            ORDER BY r.name ASC
        ");
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    private function permissionOverridesForUser(int $userId): array
    {
        $statement = $this->db->prepare("
            SELECT p.id, p.name, p.slug, p.module, up.is_allowed
            FROM user_permissions up
            INNER JOIN permissions p ON p.id = up.permission_id
            WHERE up.user_id = :user_id
            ORDER BY p.module ASC, p.name ASC
        ");
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    private function syncRoles(int $userId, mixed $roleIds): void
    {
        $ids = array_values(array_unique(array_map('intval', is_array($roleIds) ? $roleIds : [])));

        if ($ids === []) {
            throw new InvalidArgumentException('At least one role is required.');
        }

        $this->db->prepare('DELETE FROM user_roles WHERE user_id = :user_id')->execute(['user_id' => $userId]);
        $insert = $this->db->prepare('INSERT IGNORE INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)');

        foreach ($ids as $roleId) {
            if ($roleId > 0) {
                $insert->execute(['user_id' => $userId, 'role_id' => $roleId]);
            }
        }
    }

    private function syncPermissionOverrides(int $userId, mixed $allowIds, mixed $denyIds): void
    {
        $allow = array_values(array_unique(array_map('intval', is_array($allowIds) ? $allowIds : [])));
        $deny = array_values(array_unique(array_map('intval', is_array($denyIds) ? $denyIds : [])));
        $denyLookup = array_flip($deny);

        $this->db->prepare('DELETE FROM user_permissions WHERE user_id = :user_id')->execute(['user_id' => $userId]);
        $insert = $this->db->prepare('INSERT INTO user_permissions (user_id, permission_id, is_allowed, created_at, updated_at) VALUES (:user_id, :permission_id, :is_allowed, NOW(), NOW())');

        foreach ($allow as $permissionId) {
            if ($permissionId > 0 && !isset($denyLookup[$permissionId])) {
                $insert->execute(['user_id' => $userId, 'permission_id' => $permissionId, 'is_allowed' => 1]);
            }
        }

        foreach ($deny as $permissionId) {
            if ($permissionId > 0) {
                $insert->execute(['user_id' => $userId, 'permission_id' => $permissionId, 'is_allowed' => 0]);
            }
        }
    }
}
