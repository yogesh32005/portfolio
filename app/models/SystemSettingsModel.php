<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class SystemSettingsModel extends Model
{
    private const DEFAULT_SETTINGS = [
        'brand_name' => 'Yogesh Mishra',
        'site_title' => 'Yogesh Mishra - Web Developer Portfolio hello',
        'contact_email' => 'admin@yogeshmishra.com',
        'phone_number' => '',
        'address' => '',
        'hero_title' => 'Building modern digital experiences',
        'hero_description' => 'Portfolio, products, and admin workflows managed from one place.',
        'about_text' => 'Experienced full-stack developer building reliable PHP and JavaScript products.',
        'github_url' => '',
        'linkedin_url' => '',
        'twitter_url' => '',
        'instagram_url' => '',
        'meta_description' => 'Portfolio website and admin dashboard for Yogesh Mishra.',
        'meta_keywords' => 'portfolio, php, mysql, web developer',
        'logo_url' => '',
        'favicon_url' => '',
        'maintenance_mode' => '0',
        'maintenance_message' => 'The site is temporarily unavailable while maintenance is in progress. Please check back soon.',
        'enable_projects_module' => '1',
        'enable_skills_module' => '1',
        'enable_testimonials_module' => '1',
        'enable_blog_module' => '1',
        'monthly_backup_enabled' => '0',
        'monthly_backup_day' => '1',
        'last_monthly_backup_period' => '',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->ensureInfrastructure();
        $this->seedDefaults();
    }

    public function getAll(): array
    {
        $statement = $this->db->query('SELECT setting_key, setting_value FROM site_settings ORDER BY id ASC');
        $settings = [];

        foreach ($statement->fetchAll() as $row) {
            $settings[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
        }

        return $settings;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $statement = $this->db->prepare('SELECT setting_value FROM site_settings WHERE setting_key = :setting_key LIMIT 1');
        $statement->execute(['setting_key' => $key]);
        $value = $statement->fetchColumn();

        return $value === false ? $default : $value;
    }

    public function saveMany(array $settings, array $types = []): void
    {
        $statement = $this->db->prepare("
            INSERT INTO site_settings (setting_key, setting_value, setting_type, description, created_at, updated_at)
            VALUES (:setting_key, :setting_value, :setting_type, NULL, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                setting_value = VALUES(setting_value),
                setting_type = VALUES(setting_type),
                updated_at = NOW()
        ");

        foreach ($settings as $key => $value) {
            $statement->execute([
                'setting_key' => $key,
                'setting_value' => $this->stringifyValue($value),
                'setting_type' => $types[$key] ?? $this->inferType($value),
            ]);
        }
    }

    public function getBackups(int $limit = 20): array
    {
        $statement = $this->db->prepare("
            SELECT b.*, u.full_name AS created_by_name
            FROM backups_log b
            LEFT JOIN users u ON u.id = b.created_by
            ORDER BY b.created_at DESC, b.id DESC
            LIMIT :limit
        ");
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function findBackup(int $backupId): ?array
    {
        $statement = $this->db->prepare("
            SELECT b.*, u.full_name AS created_by_name
            FROM backups_log b
            LEFT JOIN users u ON u.id = b.created_by
            WHERE b.id = :id
            LIMIT 1
        ");
        $statement->execute(['id' => $backupId]);

        return $statement->fetch() ?: null;
    }

    public function createBackupRecord(array $payload): int
    {
        $statement = $this->db->prepare("
            INSERT INTO backups_log (
                filename, file_path, file_size, backup_type, status, notes, created_by, created_at
            ) VALUES (
                :filename, :file_path, :file_size, :backup_type, :status, :notes, :created_by, NOW()
            )
        ");
        $statement->execute([
            'filename' => (string) $payload['filename'],
            'file_path' => (string) $payload['file_path'],
            'file_size' => max(0, (int) ($payload['file_size'] ?? 0)),
            'backup_type' => in_array((string) ($payload['backup_type'] ?? 'manual'), ['manual', 'monthly'], true)
                ? (string) $payload['backup_type']
                : 'manual',
            'status' => in_array((string) ($payload['status'] ?? 'completed'), ['completed', 'failed'], true)
                ? (string) $payload['status']
                : 'completed',
            'notes' => $this->nullableString($payload['notes'] ?? null),
            'created_by' => !empty($payload['created_by']) ? (int) $payload['created_by'] : null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function getActivityLogs(int $limit = 30): array
    {
        $statement = $this->db->prepare("
            SELECT l.*, u.full_name AS user_name, u.email AS user_email
            FROM activity_logs l
            LEFT JOIN users u ON u.id = l.user_id
            ORDER BY l.created_at DESC, l.id DESC
            LIMIT :limit
        ");
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function ensureInfrastructure(): void
    {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS backups_log (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                filename VARCHAR(255) NOT NULL,
                file_path VARCHAR(500) NOT NULL,
                file_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
                backup_type ENUM('manual', 'monthly') NOT NULL DEFAULT 'manual',
                status ENUM('completed', 'failed') NOT NULL DEFAULT 'completed',
                notes TEXT DEFAULT NULL,
                created_by INT UNSIGNED DEFAULT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                KEY idx_backups_log_created_at (created_at),
                KEY idx_backups_log_created_by (created_by),
                CONSTRAINT fk_backups_log_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            )
        ");
    }

    private function seedDefaults(): void
    {
        $existing = array_keys($this->getAll());
        $missing = array_diff_key(self::DEFAULT_SETTINGS, array_flip($existing));

        if ($missing === []) {
            return;
        }

        $types = [];
        foreach ($missing as $key => $value) {
            $types[$key] = $this->inferType($value);
        }

        $this->saveMany($missing, $types);
    }

    private function stringifyValue(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';
        }

        return trim((string) ($value ?? ''));
    }

    private function inferType(mixed $value): string
    {
        if (is_bool($value) || $value === '0' || $value === '1') {
            return 'boolean';
        }

        if (is_int($value) || is_float($value)) {
            return 'number';
        }

        if (is_array($value)) {
            return 'json';
        }

        return 'string';
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));
        return $value === '' ? null : $value;
    }
}
