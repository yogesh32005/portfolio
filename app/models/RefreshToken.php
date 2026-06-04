<?php

namespace App\Models;

use App\Core\Model;

class RefreshToken extends Model
{
    public function create(int $userId, string $jti, string $plainToken, int $expiresAt, ?string $ipAddress, ?string $userAgent): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO auth_refresh_tokens (user_id, jti, token_hash, expires_at, ip_address, user_agent, created_at, updated_at)
             VALUES (:user_id, :jti, :token_hash, :expires_at, :ip_address, :user_agent, NOW(), NOW())'
        );

        $statement->execute([
            'user_id' => $userId,
            'jti' => $jti,
            'token_hash' => password_hash($plainToken, PASSWORD_BCRYPT),
            'expires_at' => gmdate('Y-m-d H:i:s', $expiresAt),
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }

    public function findActiveByJti(string $jti): ?array
    {
        $statement = $this->db->prepare(
            'SELECT * FROM auth_refresh_tokens
             WHERE jti = :jti
               AND revoked_at IS NULL
               AND expires_at > UTC_TIMESTAMP()
             LIMIT 1'
        );
        $statement->execute(['jti' => $jti]);

        return $statement->fetch() ?: null;
    }

    public function revokeByJti(string $jti): void
    {
        $statement = $this->db->prepare('UPDATE auth_refresh_tokens SET revoked_at = NOW(), updated_at = NOW() WHERE jti = :jti AND revoked_at IS NULL');
        $statement->execute(['jti' => $jti]);
    }

    public function touch(int $id): void
    {
        $statement = $this->db->prepare('UPDATE auth_refresh_tokens SET last_used_at = NOW(), updated_at = NOW() WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
