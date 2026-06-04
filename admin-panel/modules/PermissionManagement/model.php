<?php

declare(strict_types=1);

class PermissionManagementModel
{
    public function __construct(private PDO $db)
    {
    }

    public function permissions(): array
    {
        return $this->db->query("
            SELECT p.*,
                   COUNT(DISTINCT rp.role_id) AS role_count,
                   COUNT(DISTINCT up.user_id) AS user_override_count
            FROM permissions p
            LEFT JOIN role_permissions rp ON rp.permission_id = p.id
            LEFT JOIN user_permissions up ON up.permission_id = p.id
            GROUP BY p.id
            ORDER BY p.module ASC, p.name ASC
        ")->fetchAll();
    }

    public function find(int $permissionId): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM permissions WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $permissionId]);
        return $statement->fetch() ?: null;
    }

    public function create(array $payload): int
    {
        $data = $this->payload($payload);
        $statement = $this->db->prepare("
            INSERT INTO permissions (name, slug, module, description, created_at, updated_at)
            VALUES (:name, :slug, :module, :description, NOW(), NOW())
        ");
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $permissionId, array $payload): void
    {
        if (!$this->find($permissionId)) {
            throw new InvalidArgumentException('Permission not found.');
        }

        $data = $this->payload($payload);
        $data['id'] = $permissionId;
        $statement = $this->db->prepare("
            UPDATE permissions
            SET name = :name, slug = :slug, module = :module, description = :description, updated_at = NOW()
            WHERE id = :id
        ");
        $statement->execute($data);
    }

    public function delete(int $permissionId): void
    {
        $permission = $this->find($permissionId);
        if (!$permission) {
            throw new InvalidArgumentException('Permission not found.');
        }

        if (in_array((string) $permission['slug'], \App\Core\Rbac::corePermissionSlugs(), true)) {
            throw new InvalidArgumentException('Core permissions cannot be deleted.');
        }

        $statement = $this->db->prepare('DELETE FROM permissions WHERE id = :id');
        $statement->execute(['id' => $permissionId]);
    }

    private function payload(array $payload): array
    {
        $name = trim((string) ($payload['name'] ?? ''));
        $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '_', (string) ($payload['slug'] ?? $name)), '_'));
        $module = trim((string) ($payload['module'] ?? 'general'));

        if ($name === '' || $slug === '' || $module === '') {
            throw new InvalidArgumentException('Permission name, slug, and module are required.');
        }

        return [
            'name' => $name,
            'slug' => $slug,
            'module' => $module,
            'description' => trim((string) ($payload['description'] ?? '')) ?: null,
        ];
    }
}
