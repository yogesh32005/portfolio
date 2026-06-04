<?php

namespace App\Services;

use App\Core\Database;
use PDO;

class AdminActivityLogService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function log(
        ?int $userId,
        string $action,
        string $description,
        ?string $resourceType = null,
        ?int $resourceId = null
    ): void {
        $statement = $this->db->prepare("
            INSERT INTO activity_logs (
                user_id, action, description, ip_address, user_agent, resource_type, resource_id, created_at
            ) VALUES (
                :user_id, :action, :description, :ip_address, :user_agent, :resource_type, :resource_id, NOW()
            )
        ");

        $statement->execute([
            'user_id' => $userId,
            'action' => trim($action),
            'description' => trim($description),
            'ip_address' => $this->clientIp(),
            'user_agent' => $this->clientUserAgent(),
            'resource_type' => $resourceType !== null ? trim($resourceType) : null,
            'resource_id' => $resourceId,
        ]);
    }

    public static function record(
        ?int $userId,
        string $action,
        string $description,
        ?string $resourceType = null,
        ?int $resourceId = null
    ): void {
        (new self())->log($userId, $action, $description, $resourceType, $resourceId);
    }

    private function clientIp(): ?string
    {
        $value = trim((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
        return $value === '' ? null : $value;
    }

    private function clientUserAgent(): ?string
    {
        $value = trim((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        return $value === '' ? null : $value;
    }
}
