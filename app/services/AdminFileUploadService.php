<?php

namespace App\Services;

use RuntimeException;

class AdminFileUploadService
{
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'ico'];
    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/x-icon', 'image/vnd.microsoft.icon'];

    public function uploadImage(array $file, string $directory): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        $originalName = (string) ($file['name'] ?? '');
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new RuntimeException('Unsupported image format.');
        }

        $mimeType = mime_content_type($tmpName) ?: '';
        if (!in_array($mimeType, self::ALLOWED_MIME_TYPES, true)) {
            throw new RuntimeException('Invalid uploaded image.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > 5 * 1024 * 1024) {
            throw new RuntimeException('Image must be smaller than 5MB.');
        }

        $baseDirectory = dirname(__DIR__, 2) . '/uploads/' . trim($directory, '/');
        if (!is_dir($baseDirectory) && !mkdir($baseDirectory, 0775, true) && !is_dir($baseDirectory)) {
            throw new RuntimeException('Unable to create upload directory.');
        }

        $filename = trim($directory, '/') . '_' . bin2hex(random_bytes(10)) . '.' . $extension;
        $destination = $baseDirectory . '/' . $filename;

        if (!move_uploaded_file($tmpName, $destination)) {
            throw new RuntimeException('Unable to store uploaded file.');
        }

        return base_url('./uploads/' . trim($directory, '/') . '/' . $filename);
    }
}
