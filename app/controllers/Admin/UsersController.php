<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Models\Admin\AdminUsersModel;

class UsersController extends BaseAdminController
{
    protected string $permission = 'manage_users';

    public function index(Request $request): void
    {
        $this->renderAdmin('admin/modules/users/index', [
            'usersData' => (new AdminUsersModel())->all(),
            'currentAdminId' => (int) ($this->currentAdmin()['id'] ?? 0),
        ], 'users');
    }

    public function data(Request $request): void
    {
        $users = (new AdminUsersModel())->all();
        $this->json(true, 'Users loaded.', [
            'users' => $users,
            'stats' => [
                'totalUsers' => count($users),
                'activeUsers' => count(array_filter($users, static fn (array $user): bool => !empty($user['is_active']))),
                'adminUsers' => count(array_filter($users, static fn (array $user): bool => ($user['role'] ?? '') === 'admin')),
                'moderatorUsers' => count(array_filter($users, static fn (array $user): bool => ($user['role'] ?? '') === 'moderator')),
            ],
        ]);
    }

    public function show(Request $request): void
    {
        $user = (new AdminUsersModel())->find((int) $request->input('id', 0));

        if ($user === null) {
            $this->json(false, 'User not found.', null, 404);
        }

        $this->json(true, 'User loaded.', ['user' => $user]);
    }

    public function store(Request $request): void
    {
        $userId = (new AdminUsersModel())->store($_POST);
        $this->json(true, 'User created successfully!', ['user_id' => $userId]);
    }

    public function update(Request $request): void
    {
        (new AdminUsersModel())->update((int) ($_POST['user_id'] ?? 0), $_POST);
        $this->json(true, 'User updated successfully!');
    }

    public function delete(Request $request): void
    {
        (new AdminUsersModel())->delete((int) $request->input('user_id', 0));
        $this->json(true, 'User deleted successfully!');
    }

    private function currentAdmin(): array
    {
        return \App\Core\Auth::user() ?? [];
    }
}
