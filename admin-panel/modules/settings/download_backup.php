<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_settings');
$settingsModel = new \App\Models\SystemSettingsModel();
$backup = $settingsModel->findBackup((int) ($_GET['id'] ?? 0));
if (!$backup || !is_file((string) $backup['file_path'])) {
    \App\Core\Flash::set('admin_flash', ['type' => 'error', 'message' => 'Backup file could not be found.']);
    header('Location: system_settings.php', true, 302);
    exit;
}
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename((string) $backup['filename']) . '"');
header('Content-Length: ' . filesize((string) $backup['file_path']));
readfile((string) $backup['file_path']);
exit;
