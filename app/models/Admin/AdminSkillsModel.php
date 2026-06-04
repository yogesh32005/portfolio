<?php

namespace App\Models\Admin;

class AdminSkillsModel extends AdminPageModel
{
    public function all(): array
    {
        return $this->repository()->getSkillsAdmin();
    }

    public function store(array $payload): int
    {
        return $this->repository()->createSkill($payload);
    }

    public function update(int $skillId, array $payload): void
    {
        $this->repository()->updateSkill($skillId, $payload);
    }

    public function delete(int $skillId): void
    {
        $this->repository()->deleteSkill($skillId);
    }
}
