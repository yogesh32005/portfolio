<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

use App\Core\Csrf;

require_admin_permission('manage_projects');
admin_require_post();
if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) { admin_json(false, 'Security validation failed.', [], 422); }
admin_repository()->deleteProject((int) ($_POST['project_id'] ?? 0));
admin_json(true, 'Project deleted successfully!');
