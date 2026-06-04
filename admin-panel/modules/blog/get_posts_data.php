<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';


require_admin_permission('manage_blog');
$posts = admin_repository()->getPosts();
admin_json(true, 'Posts loaded.', ['posts' => $posts]);
