<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Models\Admin\AdminBlogModel;
use App\Services\AdminFileUploadService;

class BlogController extends BaseAdminController
{
    protected string $permission = 'manage_blog';

    public function index(Request $request): void
    {
        $this->renderAdmin('admin/modules/blog/index', [
            'posts' => (new AdminBlogModel())->all(),
        ], 'blog');
    }

    public function data(Request $request): void
    {
        $posts = (new AdminBlogModel())->all();
        $this->json(true, 'Posts loaded.', ['posts' => $posts]);
    }

    public function store(Request $request): void
    {
        $payload = $_POST;

        if (isset($_FILES['featured_image_file']) && is_array($_FILES['featured_image_file']) && (int) ($_FILES['featured_image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $payload['featured_image'] = (new AdminFileUploadService())->uploadImage($_FILES['featured_image_file'], 'blog');
        }

        $postId = (new AdminBlogModel())->store($payload);
        $this->json(true, 'Blog post created successfully.', ['post_id' => $postId]);
    }

    public function update(Request $request): void
    {
        $payload = $_POST;

        if (isset($_FILES['featured_image_file']) && is_array($_FILES['featured_image_file']) && (int) ($_FILES['featured_image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $payload['featured_image'] = (new AdminFileUploadService())->uploadImage($_FILES['featured_image_file'], 'blog');
        }

        (new AdminBlogModel())->update((int) ($_POST['post_id'] ?? 0), $payload);
        $this->json(true, 'Blog post updated successfully.');
    }

    public function delete(Request $request): void
    {
        (new AdminBlogModel())->delete((int) $request->input('post_id', 0));
        $this->json(true, 'Blog post deleted successfully.');
    }
}
