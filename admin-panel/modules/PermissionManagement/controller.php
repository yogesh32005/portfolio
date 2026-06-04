<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';
require_once __DIR__ . '/model.php';

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Flash;
use App\Core\Rbac;

$adminUser = require_admin_permission('manage_permissions');
Rbac::syncCorePermissions();
$model = new PermissionManagementModel(Database::connection());
$action = (string) ($_GET['action'] ?? 'list');
$permissionId = (int) ($_GET['id'] ?? ($_POST['permission_id'] ?? 0));

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) {
        Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed.']);
        header('Location: index.php', true, 302);
        exit;
    }

    try {
        if ($action === 'store') {
            $model->create($_POST);
            Flash::set('admin_flash', ['type' => 'success', 'message' => 'Permission created successfully.']);
        } elseif ($action === 'update') {
            $model->update($permissionId, $_POST);
            Flash::set('admin_flash', ['type' => 'success', 'message' => 'Permission updated successfully.']);
        } elseif ($action === 'delete') {
            $model->delete($permissionId);
            Flash::set('admin_flash', ['type' => 'success', 'message' => 'Permission deleted successfully.']);
        }
    } catch (Throwable $exception) {
        Flash::set('admin_flash', ['type' => 'error', 'message' => $exception->getMessage()]);
    }

    header('Location: index.php', true, 302);
    exit;
}

$adminNavigationKey = 'rbac_permissions';
$permissions = $model->permissions();
$permission = $permissionId > 0 ? $model->find($permissionId) : null;

if ($action === 'create') {
    include __DIR__ . '/views/create.php';
    return;
}

if ($action === 'edit' && $permission) {
    include __DIR__ . '/views/edit.php';
    return;
}

include __DIR__ . '/views/list.php';
