<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

use App\Core\Csrf;

require_admin_permission('manage_blog');
admin_require_post();
if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) { admin_json(false, 'Security validation failed.', [], 422); }
$payload = $_POST;
if (isset($_FILES['image_file']) && is_array($_FILES['image_file']) && (int) ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    $payload['featured_image'] = (new \App\Services\AdminFileUploadService())->uploadImage($_FILES['image_file'], 'blog');
}
admin_repository()->updatePost((int) ($_POST['post_id'] ?? 0), $payload);
admin_json(true, 'Post updated successfully!');
