<?php

namespace App\Services;

use App\Models\SystemSettingsModel;

class MaintenanceModeService
{
    private ?array $settings = null;

    public static function enforce(): void
    {
        (new self())->guard();
    }

    private function guard(): void
    {
        if (PHP_SAPI === 'cli') {
            return;
        }

        $settings = $this->settings();
        if (!$this->isTruthy($settings['maintenance_mode'] ?? '0')) {
            return;
        }

        $path = $this->requestPath();
        if ($this->isAllowedPath($path)) {
            return;
        }

        $message = trim((string) ($settings['maintenance_message'] ?? ''));
        if ($message === '') {
            $message = 'The site is temporarily unavailable while maintenance is in progress. Please check back soon.';
        }

        if ($this->isApiRequest($path)) {
            http_response_code(503);
            header('Content-Type: application/json; charset=utf-8');
            header('Retry-After: 3600');
            echo json_encode([
                'success' => false,
                'message' => $message,
                'data' => [
                    'maintenance' => true,
                ],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        http_response_code(503);
        header('Content-Type: text/html; charset=utf-8');
        header('Retry-After: 3600');

        $siteTitle = htmlspecialchars((string) ($settings['site_title'] ?? 'Site Maintenance'), ENT_QUOTES, 'UTF-8');
        $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

        echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$siteTitle} | Maintenance</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: linear-gradient(135deg, #020617, #111827); color: #f8fafc; font-family: Arial, Helvetica, sans-serif; }
        .card { max-width: 680px; margin: 24px; padding: 40px; border-radius: 28px; background: rgba(15, 23, 42, 0.88); border: 1px solid rgba(148, 163, 184, 0.2); box-shadow: 0 30px 80px rgba(2, 6, 23, 0.45); text-align: center; }
        .badge { display: inline-block; margin-bottom: 18px; padding: 8px 14px; border-radius: 999px; background: rgba(249, 115, 22, 0.14); color: #fdba74; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; }
        h1 { margin: 0 0 16px; font-size: clamp(2rem, 5vw, 3.2rem); }
        p { margin: 0; color: #cbd5e1; font-size: 1.05rem; line-height: 1.7; }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">Maintenance Mode</div>
        <h1>We'll be back shortly</h1>
        <p>{$safeMessage}</p>
    </div>
</body>
</html>
HTML;
        exit;
    }

    private function settings(): array
    {
        if ($this->settings === null) {
            $this->settings = (new SystemSettingsModel())->getAll();
        }

        return $this->settings;
    }

    private function requestPath(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $basePath = (string) config('app.base_path', '');

        if ($basePath !== '' && $basePath !== '/' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }

        return '/' . ltrim($path, '/');
    }

    private function isApiRequest(string $path): bool
    {
        return str_starts_with($path, '/api/');
    }

    private function isAllowedPath(string $path): bool
    {
        $allowedPrefixes = [
            '/admin',
            '/admin-panel',
            '/api/admin',
            '/public/index.php/admin',
            '/public/uploads',
            '/assets',
            '/resume',
        ];

        foreach ($allowedPrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return true;
            }
        }

        return in_array($path, ['/admin.php', '/favicon.ico'], true);
    }

    private function isTruthy(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'yes', 'on'], true);
    }
}
