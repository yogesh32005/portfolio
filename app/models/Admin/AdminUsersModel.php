<?php

namespace App\Models\Admin;

class AdminUsersModel extends AdminPageModel
{
    public function all(): array
    {
        return $this->repository()->getUsers();
    }

    public function find(int $userId): ?array
    {
        return $this->repository()->findUser($userId);
    }

    public function store(array $payload): int
    {
        return $this->repository()->createUser($payload);
    }

    public function update(int $userId, array $payload): void
    {
        $this->repository()->updateUser($userId, $payload);
    }

    public function delete(int $userId): void
    {
        $this->repository()->deleteUser($userId);
    }
}
