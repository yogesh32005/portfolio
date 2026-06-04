<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/rbac.php';

use App\Core\Csrf;

$adminUser = require_admin_permission('access_admin_panel');
admin_require_post();

if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) {
    admin_json(false, 'Security validation failed.', [], 422);
}

$action = (string) ($_POST['action'] ?? '');
if ($action === 'mark_read') {
    admin_repository()->markNotificationRead((int) ($_POST['notification_id'] ?? 0), (int) $adminUser['id']);
    admin_json(true, 'Notification updated.');
}

admin_json(false, 'Unsupported notification action.', [], 422);
