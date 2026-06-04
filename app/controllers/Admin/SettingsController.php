<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Request;
use App\Models\PortfolioRepository;
use App\Models\SystemSettingsModel;
use App\Services\AdminActivityLogService;
use App\Services\AdminFileUploadService;
use App\Services\BackupService;
use Throwable;

class SettingsController extends BaseAdminController
{
    public function profile(Request $request): void
    {
        $repository = new PortfolioRepository();
        $currentAdmin = Auth::user();

        if ($request->method() === 'POST') {
            if (!Csrf::validate((string) $request->input('_token'))) {
                Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed. Please refresh and try again.']);
                $this->redirect(app_url('admin-panel/profile'));
            }

            try {
                $payload = $_POST;

                if (isset($_FILES['avatar_file']) && is_array($_FILES['avatar_file']) && (int) ($_FILES['avatar_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                    $payload['avatar_url'] = (new AdminFileUploadService())->uploadImage($_FILES['avatar_file'], 'avatars');
                }

                $repository->updateAdminProfile((int) ($currentAdmin['id'] ?? 0), $payload);
                (new AdminActivityLogService())->log((int) ($currentAdmin['id'] ?? 0), 'admin.profile.updated', 'Admin profile updated.', 'user', (int) ($currentAdmin['id'] ?? 0));
                Flash::set('admin_flash', ['type' => 'success', 'message' => 'Profile updated successfully.']);
            } catch (Throwable $exception) {
                Flash::set('admin_flash', ['type' => 'error', 'message' => $exception->getMessage()]);
            }

            $this->redirect(app_url('admin-panel/profile'));
        }

        $freshAdmin = $repository->findUser((int) ($currentAdmin['id'] ?? 0)) ?? ($currentAdmin ?? []);
        $this->renderAdmin('admin/modules/settings/profile', ['currentAdmin' => $freshAdmin], 'profile');
    }

    public function system(Request $request): void
    {
        $this->guardPermission('manage_settings');

        $settingsModel = new SystemSettingsModel();
        $currentAdmin = Auth::user();
        $activityLogService = new AdminActivityLogService();
        $backupService = new BackupService($settingsModel, $activityLogService);

        try {
            $backupService->maybeCreateMonthlyBackup((int) ($currentAdmin['id'] ?? 0));
        } catch (Throwable) {
        }

        if ($request->method() === 'POST') {
            if (!Csrf::validate((string) $request->input('_token'))) {
                Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed. Please retry.']);
                $this->redirect(app_url('admin-panel/settings'));
            }

            try {
                $action = (string) $request->input('action', 'save_settings');

                if ($action === 'create_backup') {
                    $backupService->createManualBackup((int) ($currentAdmin['id'] ?? 0));
                    Flash::set('admin_flash', ['type' => 'success', 'message' => 'System backup created successfully.']);
                } else {
                    $settingsModel->saveMany($this->settingsPayload($request), $this->settingTypes());
                    Flash::set('admin_flash', ['type' => 'success', 'message' => 'System settings updated successfully.']);
                }
            } catch (Throwable $exception) {
                Flash::set('admin_flash', ['type' => 'error', 'message' => $exception->getMessage()]);
            }

            $this->redirect(app_url('admin-panel/settings'));
        }

        $this->renderAdmin('admin/modules/settings/system_settings', [
            'settings' => $settingsModel->getAll(),
            'backups' => $settingsModel->getBackups(12),
            'activityLogs' => $settingsModel->getActivityLogs(15),
        ], 'system_settings');
    }

    public function downloadBackup(Request $request, string $backupId): void
    {
        $this->guardPermission('manage_settings');

        $settingsModel = new SystemSettingsModel();
        $backup = $settingsModel->findBackup((int) $backupId);

        if (!$backup || !is_file((string) $backup['file_path'])) {
            Flash::set('admin_flash', ['type' => 'error', 'message' => 'Backup file could not be found.']);
            $this->redirect(app_url('admin-panel/settings'));
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename((string) $backup['filename']) . '"');
        header('Content-Length: ' . filesize((string) $backup['file_path']));
        readfile((string) $backup['file_path']);
        exit;
    }

    private function settingsPayload(Request $request): array
    {
        $uploadService = new AdminFileUploadService();
        $settings = [
            'brand_name' => trim((string) $request->input('brand_name', '')),
            'site_title' => trim((string) $request->input('site_title', '')),
            'contact_email' => trim((string) $request->input('contact_email', '')),
            'phone_number' => trim((string) $request->input('phone_number', '')),
            'address' => trim((string) $request->input('address', '')),
            'hero_title' => trim((string) $request->input('hero_title', '')),
            'hero_description' => trim((string) $request->input('hero_description', '')),
            'about_text' => trim((string) $request->input('about_text', '')),
            'github_url' => trim((string) $request->input('github_url', '')),
            'linkedin_url' => trim((string) $request->input('linkedin_url', '')),
            'twitter_url' => trim((string) $request->input('twitter_url', '')),
            'instagram_url' => trim((string) $request->input('instagram_url', '')),
            'meta_description' => trim((string) $request->input('meta_description', '')),
            'meta_keywords' => trim((string) $request->input('meta_keywords', '')),
            'logo_url' => trim((string) $request->input('logo_url', '')),
            'favicon_url' => trim((string) $request->input('favicon_url', '')),
            'maintenance_mode' => $request->input('maintenance_mode') ? '1' : '0',
            'maintenance_message' => trim((string) $request->input('maintenance_message', '')),
            'enable_projects_module' => $request->input('enable_projects_module') ? '1' : '0',
            'enable_skills_module' => $request->input('enable_skills_module') ? '1' : '0',
            'enable_testimonials_module' => $request->input('enable_testimonials_module') ? '1' : '0',
            'enable_blog_module' => $request->input('enable_blog_module') ? '1' : '0',
            'monthly_backup_enabled' => $request->input('monthly_backup_enabled') ? '1' : '0',
            'monthly_backup_day' => (string) max(1, min(28, (int) $request->input('monthly_backup_day', 1))),
        ];

        if (isset($_FILES['logo_file']) && is_array($_FILES['logo_file']) && (int) ($_FILES['logo_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $settings['logo_url'] = $uploadService->uploadImage($_FILES['logo_file'], 'branding');
        }

        if (isset($_FILES['favicon_file']) && is_array($_FILES['favicon_file']) && (int) ($_FILES['favicon_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $settings['favicon_url'] = $uploadService->uploadImage($_FILES['favicon_file'], 'branding');
        }

        return $settings;
    }

    private function settingTypes(): array
    {
        return [
            'maintenance_mode' => 'boolean',
            'enable_projects_module' => 'boolean',
            'enable_skills_module' => 'boolean',
            'enable_testimonials_module' => 'boolean',
            'enable_blog_module' => 'boolean',
            'monthly_backup_enabled' => 'boolean',
            'monthly_backup_day' => 'number',
        ];
    }
}
