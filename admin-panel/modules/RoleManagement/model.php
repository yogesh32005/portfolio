<?php

declare(strict_types=1);

class RoleManagementModel
{
    public function __construct(private PDO $db)
    {
    }

    public function roles(): array
    {
        $roles = $this->db->query("
            SELECT r.*,
                   COUNT(DISTINCT ur.user_id) AS user_count,
                   COUNT(DISTINCT rp.permission_id) AS permission_count
            FROM roles r
            LEFT JOIN user_roles ur ON ur.role_id = r.id
            LEFT JOIN role_permissions rp ON rp.role_id = r.id
            GROUP BY r.id
            ORDER BY r.is_system DESC, r.name ASC
        ")->fetchAll();

        foreach ($roles as &$role) {
            $role['permissions'] = $this->permissionsForRole((int) $role['id']);
        }

        return $roles;
    }

    public function permissions(): array
    {
        return $this->db->query("SELECT id, name, slug, module FROM permissions ORDER BY module ASC, name ASC")->fetchAll();
    }

    public function findRole(int $roleId): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM roles WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $roleId]);
        $role = $statement->fetch() ?: null;

        if ($role) {
            $role['permission_ids'] = array_map('intval', array_column($this->permissionsForRole($roleId), 'id'));
        }

        return $role;
    }

    public function create(array $payload): int
    {
        $name = trim((string) ($payload['name'] ?? ''));
        $slug = $this->slug((string) ($payload['slug'] ?? $name));

        if ($name === '' || $slug === '') {
            throw new InvalidArgumentException('Role name is required.');
        }

        $statement = $this->db->prepare("
            INSERT INTO roles (name, slug, description, is_system, created_at, updated_at)
            VALUES (:name, :slug, :description, 0, NOW(), NOW())
        ");
        $statement->execute([
            'name' => $name,
            'slug' => $slug,
            'description' => $this->nullable($payload['description'] ?? null),
        ]);

        $roleId = (int) $this->db->lastInsertId();
        $this->syncPermissions($roleId, $payload['permission_ids'] ?? []);

        return $roleId;
    }

    public function update(int $roleId, array $payload): void
    {
        $role = $this->findRole($roleId);
        if (!$role) {
            throw new InvalidArgumentException('Role not found.');
        }

        $name = trim((string) ($payload['name'] ?? ''));
        $slug = $this->slug((string) ($payload['slug'] ?? $name));

        if ($name === '' || $slug === '') {
            throw new InvalidArgumentException('Role name is required.');
        }

        $statement = $this->db->prepare("
            UPDATE roles
            SET name = :name, slug = :slug, description = :description, updated_at = NOW()
            WHERE id = :id
        ");
        $statement->execute([
            'id' => $roleId,
            'name' => $name,
            'slug' => $slug,
            'description' => $this->nullable($payload['description'] ?? null),
        ]);

        $this->syncPermissions($roleId, $payload['permission_ids'] ?? []);
    }

    public function delete(int $roleId): void
    {
        $role = $this->findRole($roleId);
        if (!$role) {
            throw new InvalidArgumentException('Role not found.');
        }

        if (!empty($role['is_system'])) {
            throw new InvalidArgumentException('System roles cannot be deleted.');
        }

        $statement = $this->db->prepare('DELETE FROM roles WHERE id = :id');
        $statement->execute(['id' => $roleId]);
    }

    private function permissionsForRole(int $roleId): array
    {
        $statement = $this->db->prepare("
            SELECT p.id, p.name, p.slug, p.module
            FROM role_permissions rp
            INNER JOIN permissions p ON p.id = rp.permission_id
            WHERE rp.role_id = :role_id
            ORDER BY p.module ASC, p.name ASC
        ");
        $statement->execute(['role_id' => $roleId]);

        return $statement->fetchAll();
    }

    private function syncPermissions(int $roleId, mixed $permissionIds): void
    {
        $ids = array_values(array_unique(array_map('intval', is_array($permissionIds) ? $permissionIds : [])));

        $this->db->prepare('DELETE FROM role_permissions WHERE role_id = :role_id')->execute(['role_id' => $roleId]);
        $insert = $this->db->prepare('INSERT IGNORE INTO role_permissions (role_id, permission_id) VALUES (:role_id, :permission_id)');

        foreach ($ids as $permissionId) {
            if ($permissionId > 0) {
                $insert->execute(['role_id' => $roleId, 'permission_id' => $permissionId]);
            }
        }
    }

    private function slug(string $value): string
    {
        return strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '_', $value), '_'));
    }

    private function nullable(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));
        return $value === '' ? null : $value;
    }
}
