<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';


require_admin_permission('manage_users');
$users = array_map(static function (array $user): array { unset($user['password_hash']); return $user; }, admin_repository()->getUsers());
admin_json(true, 'Users loaded.', ['users' => $users]);
