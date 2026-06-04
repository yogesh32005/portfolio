<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/rbac.php';

$adminUser = require_admin_permission('access_admin_panel');
$notifications = admin_repository()->getNotificationsForUser((int) $adminUser['id']);
admin_json(true, 'Notifications loaded.', [
    'count' => count(array_filter($notifications, static fn (array $item): bool => empty($item['is_read']))),
    'notifications' => $notifications,
]);
