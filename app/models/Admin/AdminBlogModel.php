<?php

namespace App\Models\Admin;

class AdminBlogModel extends AdminPageModel
{
    public function all(): array
    {
        return $this->repository()->getPosts();
    }

    public function store(array $payload): int
    {
        return $this->repository()->createPost($payload);
    }

    public function update(int $postId, array $payload): void
    {
        $this->repository()->updatePost($postId, $payload);
    }

    public function delete(int $postId): void
    {
        $this->repository()->deletePost($postId);
    }
}
