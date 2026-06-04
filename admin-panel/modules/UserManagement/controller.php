<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';
require_once __DIR__ . '/model.php';

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Flash;

$adminUser = require_admin_permission('manage_users');
$model = new UserManagementModel(Database::connection());
$action = (string) ($_GET['action'] ?? 'list');
$userId = (int) ($_GET['id'] ?? ($_POST['user_id'] ?? 0));

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) {
        Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed.']);
        header('Location: index.php', true, 302);
        exit;
    }

    try {
        $model->syncAssignments($userId, $_POST);
        Flash::set('admin_flash', ['type' => 'success', 'message' => 'User RBAC assignments updated successfully.']);
    } catch (Throwable $exception) {
        Flash::set('admin_flash', ['type' => 'error', 'message' => $exception->getMessage()]);
    }

    header('Location: index.php', true, 302);
    exit;
}

$adminNavigationKey = 'rbac_users';
$users = $model->users();
$roles = $model->roles();
$permissions = $model->permissions();
$user = $userId > 0 ? $model->findUser($userId) : null;

if ($action === 'edit' && $user) {
    include __DIR__ . '/views/edit.php';
    return;
}

if ($action === 'create') {
    include __DIR__ . '/views/create.php';
    return;
}

include __DIR__ . '/views/list.php';
