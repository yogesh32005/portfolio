<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';


require_admin_permission('manage_skills');
$skills = admin_repository()->getSkillsAdmin();
admin_json(true, 'Skills loaded.', ['skills' => $skills]);
