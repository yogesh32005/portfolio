<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

use App\Core\Csrf;

require_admin_permission('manage_skills');
admin_require_post();
if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) { admin_json(false, 'Security validation failed.', [], 422); }
admin_repository()->updateSkill((int) ($_POST['skill_id'] ?? 0), $_POST);
admin_json(true, 'Skill updated successfully!');
