<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';


require_admin_permission('manage_projects');
$projects = admin_repository()->getProjects();
admin_json(true, 'Projects loaded.', [
    'projects' => $projects,
    'stats' => [
        'totalProjects' => count($projects),
        'publishedProjects' => count(array_filter($projects, static fn (array $project): bool => ($project['status'] ?? '') === 'published')),
        'draftProjects' => count(array_filter($projects, static fn (array $project): bool => ($project['status'] ?? '') === 'draft')),
        'featuredProjects' => count(array_filter($projects, static fn (array $project): bool => !empty($project['featured']))),
    ],
]);
