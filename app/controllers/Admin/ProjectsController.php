<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Models\Admin\AdminProjectsModel;
use App\Services\AdminFileUploadService;

class ProjectsController extends BaseAdminController
{
    protected string $permission = 'manage_projects';

    public function index(Request $request): void
    {
        $this->renderAdmin('admin/modules/projects/index', [
            'projectsData' => (new AdminProjectsModel())->all(),
        ], 'projects');
    }

    public function data(Request $request): void
    {
        $projects = (new AdminProjectsModel())->all();
        $this->json(true, 'Projects loaded.', [
            'projects' => $projects,
            'stats' => [
                'totalProjects' => count($projects),
                'publishedProjects' => count(array_filter($projects, static fn (array $project): bool => ($project['status'] ?? '') === 'published')),
                'draftProjects' => count(array_filter($projects, static fn (array $project): bool => ($project['status'] ?? '') === 'draft')),
                'featuredProjects' => count(array_filter($projects, static fn (array $project): bool => !empty($project['featured']))),
            ],
        ]);
    }

    public function store(Request $request): void
    {
        $payload = $_POST;

        if (isset($_FILES['image_file']) && is_array($_FILES['image_file']) && (int) ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $payload['image_url'] = (new AdminFileUploadService())->uploadImage($_FILES['image_file'], 'projects');
        }

        $projectId = (new AdminProjectsModel())->store($payload);
        $this->json(true, 'Project created successfully!', ['project_id' => $projectId]);
    }

    public function update(Request $request): void
    {
        $payload = $_POST;

        if (isset($_FILES['image_file']) && is_array($_FILES['image_file']) && (int) ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $payload['image_url'] = (new AdminFileUploadService())->uploadImage($_FILES['image_file'], 'projects');
        }

        (new AdminProjectsModel())->update((int) ($_POST['project_id'] ?? 0), $payload);
        $this->json(true, 'Project updated successfully!');
    }

    public function delete(Request $request): void
    {
        (new AdminProjectsModel())->delete((int) $request->input('project_id', 0));
        $this->json(true, 'Project deleted successfully!');
    }
}
