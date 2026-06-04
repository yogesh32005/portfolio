<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';


require_admin_permission('manage_users');
$user = admin_repository()->findUser((int) ($_GET['id'] ?? 0));
if (!$user) { admin_json(false, 'User not found.', [], 404); }
unset($user['password_hash']);
admin_json(true, 'User loaded.', ['user' => $user]);
