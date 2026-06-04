<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Models\Admin\AdminSkillsModel;

class SkillsController extends BaseAdminController
{
    protected string $permission = 'manage_skills';

    public function index(Request $request): void
    {
        $this->renderAdmin('admin/modules/skills/index', [
            'skills' => (new AdminSkillsModel())->all(),
        ], 'skills');
    }

    public function data(Request $request): void
    {
        $skills = (new AdminSkillsModel())->all();
        $this->json(true, 'Skills loaded.', ['skills' => $skills]);
    }

    public function store(Request $request): void
    {
        $skillId = (new AdminSkillsModel())->store($_POST);
        $this->json(true, 'Skill created successfully.', ['skill_id' => $skillId]);
    }

    public function update(Request $request): void
    {
        (new AdminSkillsModel())->update((int) ($_POST['skill_id'] ?? 0), $_POST);
        $this->json(true, 'Skill updated successfully.');
    }

    public function delete(Request $request): void
    {
        (new AdminSkillsModel())->delete((int) $request->input('skill_id', 0));
        $this->json(true, 'Skill deleted successfully.');
    }
}
