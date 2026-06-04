<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, username, email, full_name, role, is_active, avatar_url, created_at FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        return $statement->fetch() ?: null;
    }

    public function findByApiToken(string $token): ?array
    {
        return null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash, full_name, role, is_active, created_at, updated_at, public_profile)
             VALUES (:username, :email, :password_hash, :full_name, :role, 1, NOW(), NOW(), 0)'
        );

        $statement->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            'full_name' => $data['full_name'],
            'role' => in_array($data['role'] ?? 'moderator', ['admin', 'moderator'], true) ? $data['role'] : 'moderator',
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function refreshApiToken(int $userId, string $plainToken): void
    {
        // API tokens are not part of the portfolio schema.
    }

    public function updatePassword(int $userId, string $password): void
    {
        $statement = $this->db->prepare('UPDATE users SET password_hash = :password_hash, updated_at = NOW() WHERE id = :id');
        $statement->execute([
            'id' => $userId,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
        ]);
    }

    public function all(): array
    {
        $statement = $this->db->query('SELECT id, full_name, email, role, is_active, created_at FROM users ORDER BY created_at DESC');
        return $statement->fetchAll();
    }
}
