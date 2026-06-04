<?php

namespace App\Models\Admin;

class AdminProjectsModel extends AdminPageModel
{
    public function all(): array
    {
        return $this->repository()->getProjects();
    }

    public function store(array $payload): int
    {
        return $this->repository()->createProject($payload);
    }

    public function update(int $projectId, array $payload): void
    {
        $this->repository()->updateProject($projectId, $payload);
    }

    public function delete(int $projectId): void
    {
        $this->repository()->deleteProject($projectId);
    }
}
