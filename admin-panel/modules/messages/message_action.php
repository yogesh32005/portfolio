<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

use App\Core\Csrf;

require_admin_permission('manage_messages');
if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: index.php', true, 302);
    exit;
}
if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) {
    \App\Core\Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed.']);
    header('Location: index.php', true, 302);
    exit;
}
$action = (string) ($_POST['action'] ?? '');
$messageId = (int) ($_POST['message_id'] ?? 0);
if ($action === 'mark_read') {
    admin_repository()->markMessageAsRead($messageId);
    \App\Core\Flash::set('admin_flash', ['type' => 'success', 'message' => 'Message marked as read.']);
} elseif ($action === 'delete') {
    admin_repository()->deleteMessage($messageId);
    \App\Core\Flash::set('admin_flash', ['type' => 'success', 'message' => 'Message deleted successfully.']);
}
header('Location: index.php', true, 302);
exit;
