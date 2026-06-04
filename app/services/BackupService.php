<?php

namespace App\Services;

use App\Core\Database;
use App\Models\SystemSettingsModel;
use PDO;
use RuntimeException;

class BackupService
{
    private SystemSettingsModel $settingsModel;
    private AdminActivityLogService $activityLog;

    public function __construct(?SystemSettingsModel $settingsModel = null, ?AdminActivityLogService $activityLog = null)
    {
        $this->settingsModel = $settingsModel ?? new SystemSettingsModel();
        $this->activityLog = $activityLog ?? new AdminActivityLogService();
    }

    public function createManualBackup(?int $userId = null): array
    {
        return $this->createBackup('manual', $userId, 'Manual backup created from the admin panel.');
    }

    public function maybeCreateMonthlyBackup(?int $userId = null): ?array
    {
        $settings = $this->settingsModel->getAll();

        if (!$this->isTruthy($settings['monthly_backup_enabled'] ?? '0')) {
            return null;
        }

        $configuredDay = max(1, min(28, (int) ($settings['monthly_backup_day'] ?? 1)));
        $currentDay = (int) date('j');
        $currentPeriod = date('Y-m');
        $lastPeriod = trim((string) ($settings['last_monthly_backup_period'] ?? ''));

        if ($currentDay < $configuredDay || $lastPeriod === $currentPeriod) {
            return null;
        }

        $backup = $this->createBackup('monthly', $userId, 'Automatic monthly backup created from the system settings schedule.');
        $this->settingsModel->saveMany([
            'last_monthly_backup_period' => $currentPeriod,
        ], [
            'last_monthly_backup_period' => 'string',
        ]);

        return $backup;
    }

    public function backupsDirectory(): string
    {
        return dirname(__DIR__, 2) . '/backups';
    }

    private function createBackup(string $type, ?int $userId, string $notes): array
    {
        $directory = $this->backupsDirectory();
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Unable to prepare the backup directory.');
        }

        $timestamp = date('Ymd_His');
        $filename = sprintf('portfolio_%s_%s.sql', $timestamp, $type);
        $fullPath = $directory . '/' . $filename;
        $dump = $this->buildSqlDump();

        if (file_put_contents($fullPath, $dump, LOCK_EX) === false) {
            throw new RuntimeException('Unable to write the backup file.');
        }

        $recordId = $this->settingsModel->createBackupRecord([
            'filename' => $filename,
            'file_path' => $fullPath,
            'file_size' => filesize($fullPath) ?: 0,
            'backup_type' => $type,
            'status' => 'completed',
            'notes' => $notes,
            'created_by' => $userId,
        ]);

        $this->activityLog->log(
            $userId,
            $type === 'monthly' ? 'system.backup.monthly' : 'system.backup.manual',
            sprintf('Created %s backup file %s.', $type, $filename),
            'backup',
            $recordId
        );

        return $this->settingsModel->findBackup($recordId) ?? [
            'id' => $recordId,
            'filename' => $filename,
            'file_path' => $fullPath,
            'file_size' => filesize($fullPath) ?: 0,
            'backup_type' => $type,
            'status' => 'completed',
            'notes' => $notes,
            'created_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
        ];
    }

    private function buildSqlDump(): string
    {
        $db = Database::connection();
        $tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) ?: [];

        $lines = [
            '-- Portfolio backup generated on ' . date('Y-m-d H:i:s'),
            '-- Database: ' . (string) config('database.database', 'portfolio_db'),
            'SET NAMES utf8mb4;',
            'SET FOREIGN_KEY_CHECKS = 0;',
            '',
        ];

        foreach ($tables as $table) {
            $tableName = (string) $table;
            $quotedTable = $this->quoteIdentifier($tableName);
            $createStatement = $db->query('SHOW CREATE TABLE ' . $quotedTable)->fetch(PDO::FETCH_ASSOC);

            if (!$createStatement) {
                continue;
            }

            $createSql = (string) ($createStatement['Create Table'] ?? array_values($createStatement)[1] ?? '');

            $lines[] = '--';
            $lines[] = '-- Structure for table ' . $tableName;
            $lines[] = '--';
            $lines[] = 'DROP TABLE IF EXISTS ' . $quotedTable . ';';
            $lines[] = $createSql . ';';
            $lines[] = '';

            foreach ($this->dumpTableData($db, $tableName) as $dataLine) {
                $lines[] = $dataLine;
            }

            $lines[] = '';
        }

        $lines[] = 'SET FOREIGN_KEY_CHECKS = 1;';
        $lines[] = '';

        return implode(PHP_EOL, $lines);
    }

    private function dumpTableData(PDO $db, string $table): array
    {
        $quotedTable = $this->quoteIdentifier($table);
        $statement = $db->query('SELECT * FROM ' . $quotedTable);
        $rows = $statement ? $statement->fetchAll(PDO::FETCH_ASSOC) : [];

        if ($rows === []) {
            return [];
        }

        $columns = array_keys($rows[0]);
        $quotedColumns = array_map(fn (string $column): string => $this->quoteIdentifier($column), $columns);
        $lines = [
            '--',
            '-- Data for table ' . $table,
            '--',
        ];

        foreach ($rows as $row) {
            $values = [];

            foreach ($columns as $column) {
                $values[] = $this->formatDumpValue($db, $row[$column] ?? null);
            }

            $lines[] = sprintf(
                'INSERT INTO %s (%s) VALUES (%s);',
                $quotedTable,
                implode(', ', $quotedColumns),
                implode(', ', $values)
            );
        }

        return $lines;
    }

    private function formatDumpValue(PDO $db, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return $db->quote((string) $value) ?: "''";
    }

    private function quoteIdentifier(string $value): string
    {
        return '`' . str_replace('`', '``', $value) . '`';
    }

    private function isTruthy(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'yes', 'on'], true);
    }
}
