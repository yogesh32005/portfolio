<?php
declare(strict_types=1);

use App\Core\Csrf;

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_settings');
$settingsModel = new \App\Models\SystemSettingsModel();
$activityLogService = new \App\Services\AdminActivityLogService();
$backupService = new \App\Services\BackupService($settingsModel, $activityLogService);

try {
    $backupService->maybeCreateMonthlyBackup((int) ($adminUser['id'] ?? 0));
} catch (Throwable) {
}

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) {
        \App\Core\Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed. Please retry.']);
        header('Location: system_settings.php', true, 302);
        exit;
    }

    try {
        $action = (string) ($_POST['action'] ?? 'save_settings');
        if ($action === 'create_backup') {
            $backupService->createManualBackup((int) ($adminUser['id'] ?? 0));
        } else {
            $payload = [
                'brand_name' => trim((string) ($_POST['brand_name'] ?? '')),
                'site_title' => trim((string) ($_POST['site_title'] ?? '')),
                'contact_email' => trim((string) ($_POST['contact_email'] ?? '')),
                'phone_number' => trim((string) ($_POST['phone_number'] ?? '')),
                'address' => trim((string) ($_POST['address'] ?? '')),
                'hero_title' => trim((string) ($_POST['hero_title'] ?? '')),
                'hero_description' => trim((string) ($_POST['hero_description'] ?? '')),
                'about_text' => trim((string) ($_POST['about_text'] ?? '')),
                'github_url' => trim((string) ($_POST['github_url'] ?? '')),
                'linkedin_url' => trim((string) ($_POST['linkedin_url'] ?? '')),
                'twitter_url' => trim((string) ($_POST['twitter_url'] ?? '')),
                'instagram_url' => trim((string) ($_POST['instagram_url'] ?? '')),
                'meta_description' => trim((string) ($_POST['meta_description'] ?? '')),
                'meta_keywords' => trim((string) ($_POST['meta_keywords'] ?? '')),
                'logo_url' => trim((string) ($_POST['logo_url'] ?? '')),
                'favicon_url' => trim((string) ($_POST['favicon_url'] ?? '')),
                'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0',
                'maintenance_message' => trim((string) ($_POST['maintenance_message'] ?? '')),
                'enable_about_module' => isset($_POST['enable_about_module']) ? '1' : '0',
                'enable_projects_module' => isset($_POST['enable_projects_module']) ? '1' : '0',
                'enable_certificates_module' => isset($_POST['enable_certificates_module']) ? '1' : '0',
                'enable_skills_module' => isset($_POST['enable_skills_module']) ? '1' : '0',
                'enable_testimonials_module' => isset($_POST['enable_testimonials_module']) ? '1' : '0',
                'enable_blog_module' => isset($_POST['enable_blog_module']) ? '1' : '0',
                'enable_services_module' => isset($_POST['enable_services_module']) ? '1' : '0',
                'enable_team_module' => isset($_POST['enable_team_module']) ? '1' : '0',
                'enable_clients_module' => isset($_POST['enable_clients_module']) ? '1' : '0',
                'enable_achievements_module' => isset($_POST['enable_achievements_module']) ? '1' : '0',
                'enable_process_module' => isset($_POST['enable_process_module']) ? '1' : '0',
                'enable_contact_module' => isset($_POST['enable_contact_module']) ? '1' : '0',
                'monthly_backup_enabled' => isset($_POST['monthly_backup_enabled']) ? '1' : '0',
                'monthly_backup_day' => (string) max(1, min(28, (int) ($_POST['monthly_backup_day'] ?? 1))),
            ];

            if (isset($_FILES['logo_file']) && is_array($_FILES['logo_file']) && (int) ($_FILES['logo_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $payload['logo_url'] = (new \App\Services\AdminFileUploadService())->uploadImage($_FILES['logo_file'], 'branding');
            }
            if (isset($_FILES['favicon_file']) && is_array($_FILES['favicon_file']) && (int) ($_FILES['favicon_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $payload['favicon_url'] = (new \App\Services\AdminFileUploadService())->uploadImage($_FILES['favicon_file'], 'branding');
            }

            $settingsModel->saveMany($payload);
        }

        \App\Core\Flash::set('admin_flash', ['type' => 'success', 'message' => 'System settings updated successfully.']);
        header('Location: system_settings.php', true, 302);
        exit;
    } catch (Throwable $exception) {
        \App\Core\Flash::set('admin_flash', ['type' => 'error', 'message' => $exception->getMessage()]);
        header('Location: system_settings.php', true, 302);
        exit;
    }
}

$settings = $settingsModel->getAll();
$backups = $settingsModel->getBackups(12);
$activityLogs = $settingsModel->getActivityLogs(15);
$adminNavigationKey = 'system_settings';

include_once dirname(__DIR__, 2) . '/includes/header.php';

$isEnabled = static function (string $key, string $default = '0') use ($settings): bool {
    return in_array(strtolower(trim((string) ($settings[$key] ?? $default))), ['1', 'true', 'yes', 'on'], true);
};
$formatBytes = static function (int $bytes): string {
    if ($bytes >= 1024 * 1024) {
        return number_format($bytes / (1024 * 1024), 2) . ' MB';
    }

    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    }

    return $bytes . ' B';
};
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">System Settings</h1>
                <p class="text-gray-400">Manage website-wide configuration, maintenance mode, backups, and admin activity logs.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" form="systemSettingsForm" class="inline-flex rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white hover:bg-indigo-700">
                    <i class="fas fa-save mr-2"></i>Save System Settings
                </button>
                <form method="POST" class="inline-flex">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="create_backup">
                    <button type="submit" class="inline-flex rounded-xl bg-emerald-600 px-5 py-3 font-medium text-white hover:bg-emerald-700">
                        Create Backup Now
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6 space-y-6">
        <section class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
            <div class="glass-card rounded-2xl p-6">
                <p class="text-sm text-gray-400">Maintenance Status</p>
                <p class="mt-2 text-2xl font-bold text-white"><?= $isEnabled('maintenance_mode') ? 'Enabled' : 'Disabled' ?></p>
                <p class="mt-2 text-sm <?= $isEnabled('maintenance_mode') ? 'text-yellow-400' : 'text-emerald-400' ?>">
                    <?= $isEnabled('maintenance_mode') ? 'Frontend visitors see a maintenance page.' : 'Public site is available.' ?>
                </p>
            </div>
            <div class="glass-card rounded-2xl p-6">
                <p class="text-sm text-gray-400">Backups Stored</p>
                <p class="mt-2 text-2xl font-bold text-white"><?= count($backups) ?></p>
                <p class="mt-2 text-sm text-gray-400">Stored securely in `/backups/` and downloadable from admin only.</p>
            </div>
            <div class="glass-card rounded-2xl p-6">
                <p class="text-sm text-gray-400">Monthly Backup</p>
                <p class="mt-2 text-2xl font-bold text-white"><?= $isEnabled('monthly_backup_enabled') ? 'On' : 'Off' ?></p>
                <p class="mt-2 text-sm text-gray-400">Configured for day <?= htmlspecialchars((string) ($settings['monthly_backup_day'] ?? '1'), ENT_QUOTES, 'UTF-8') ?> of each month.</p>
            </div>
            <div class="glass-card rounded-2xl p-6">
                <p class="text-sm text-gray-400">Recent Activity</p>
                <p class="mt-2 text-2xl font-bold text-white"><?= count($activityLogs) ?></p>
                <p class="mt-2 text-sm text-gray-400">Tracks backup actions, sign-ins, and system changes.</p>
            </div>
        </section>

        <form id="systemSettingsForm" method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="save_settings">

            <section class="glass-card rounded-2xl p-6">
                <h2 class="mb-4 text-lg font-semibold text-white">Website Controls</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Brand Name</label>
                        <input name="brand_name" value="<?= htmlspecialchars((string) ($settings['brand_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Site Title</label>
                        <input name="site_title" value="<?= htmlspecialchars((string) ($settings['site_title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Contact Email</label>
                        <input type="email" name="contact_email" value="<?= htmlspecialchars((string) ($settings['contact_email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Phone Number</label>
                        <input name="phone_number" value="<?= htmlspecialchars((string) ($settings['phone_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-300">Address</label>
                        <input name="address" value="<?= htmlspecialchars((string) ($settings['address'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-300">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"><?= htmlspecialchars((string) ($settings['meta_description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-300">Meta Keywords</label>
                        <input name="meta_keywords" value="<?= htmlspecialchars((string) ($settings['meta_keywords'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-300">Hero Title</label>
                        <input name="hero_title" value="<?= htmlspecialchars((string) ($settings['hero_title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-300">Hero Description</label>
                        <textarea name="hero_description" rows="3" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"><?= htmlspecialchars((string) ($settings['hero_description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-300">About Text</label>
                        <textarea name="about_text" rows="4" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"><?= htmlspecialchars((string) ($settings['about_text'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Logo URL</label>
                        <input type="url" name="logo_url" value="<?= htmlspecialchars((string) ($settings['logo_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Logo Upload</label>
                        <input type="file" name="logo_file" accept=".jpg,.jpeg,.png,.webp,.gif" class="w-full rounded-xl border border-dashed border-gray-600 bg-gray-800 px-4 py-3 text-sm text-gray-300 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Favicon URL</label>
                        <input type="url" name="favicon_url" value="<?= htmlspecialchars((string) ($settings['favicon_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Favicon Upload</label>
                        <input type="file" name="favicon_file" accept=".png,.ico" class="w-full rounded-xl border border-dashed border-gray-600 bg-gray-800 px-4 py-3 text-sm text-gray-300 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white">
                    </div>
                </div>
            </section>

            <section class="glass-card rounded-2xl p-6">
                <h2 class="mb-4 text-lg font-semibold text-white">Maintenance & Modules</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-300">Maintenance Message</label>
                        <textarea name="maintenance_message" rows="4" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"><?= htmlspecialchars((string) ($settings['maintenance_message'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <div class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                        <label class="flex items-start gap-3">
                            <input type="checkbox" name="maintenance_mode" value="1" <?= $isEnabled('maintenance_mode') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                            <span>
                                <span class="block text-sm font-medium text-white">Enable Maintenance Mode</span>
                                <span class="mt-1 block text-xs text-gray-400">Frontend pages and public API responses will show maintenance status, but admin access remains available.</span>
                            </span>
                        </label>
                    </div>
                    <div class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                        <label class="flex items-start gap-3">
                            <input type="checkbox" name="monthly_backup_enabled" value="1" <?= $isEnabled('monthly_backup_enabled') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                            <span>
                                <span class="block text-sm font-medium text-white">Enable Monthly Backup</span>
                                <span class="mt-1 block text-xs text-gray-400">A backup is automatically generated the next time an admin visits after the scheduled day each month.</span>
                            </span>
                        </label>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Monthly Backup Day</label>
                        <input type="number" min="1" max="28" name="monthly_backup_day" value="<?= htmlspecialchars((string) ($settings['monthly_backup_day'] ?? '1'), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_about_module" value="1" <?= $isEnabled('enable_about_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">About Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show the About section and journey content on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_projects_module" value="1" <?= $isEnabled('enable_projects_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Projects Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show portfolio projects on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_certificates_module" value="1" <?= $isEnabled('enable_certificates_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Certificates Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show certificates and credentials on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_skills_module" value="1" <?= $isEnabled('enable_skills_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Skills Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show the skills section and skills navigation link.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_testimonials_module" value="1" <?= $isEnabled('enable_testimonials_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Testimonials Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Enable public testimonials and related homepage navigation.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_services_module" value="1" <?= $isEnabled('enable_services_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Services Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show service cards and capabilities on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_team_module" value="1" <?= $isEnabled('enable_team_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Team Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show team members and team stats on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_clients_module" value="1" <?= $isEnabled('enable_clients_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Clients Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show client logos and partner names on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_achievements_module" value="1" <?= $isEnabled('enable_achievements_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Achievements Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show achievement metrics and highlights on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_process_module" value="1" <?= $isEnabled('enable_process_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Process Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show workflow/process steps on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_contact_module" value="1" <?= $isEnabled('enable_contact_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Contact Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Show the contact form and contact details on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                        <label class="rounded-2xl border border-gray-700 bg-gray-800/70 p-4">
                            <span class="flex items-start gap-3">
                                <input type="checkbox" name="enable_blog_module" value="1" <?= $isEnabled('enable_blog_module', '1') ? 'checked' : '' ?> class="mt-1 rounded border-gray-600 bg-gray-900 text-indigo-500">
                                <span>
                                    <span class="block text-sm font-medium text-white">Blog Section</span>
                                    <span class="mt-1 block text-xs text-gray-400">Enable blog visibility on the public homepage.</span>
                                </span>
                            </span>
                        </label>
                    </div>
                </div>
            </section>

            <section class="glass-card rounded-2xl p-6">
                <h2 class="mb-4 text-lg font-semibold text-white">Social & Public Links</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">GitHub URL</label>
                        <input type="url" name="github_url" value="<?= htmlspecialchars((string) ($settings['github_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" value="<?= htmlspecialchars((string) ($settings['linkedin_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Twitter URL</label>
                        <input type="url" name="twitter_url" value="<?= htmlspecialchars((string) ($settings['twitter_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Instagram URL</label>
                        <input type="url" name="instagram_url" value="<?= htmlspecialchars((string) ($settings['instagram_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </section>

            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 font-medium text-white hover:bg-indigo-700">Save System Settings</button>
            </div>
        </form>

        <section class="glass-card rounded-2xl p-6">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-white">Backup Files</h2>
                    <p class="mt-2 text-sm text-gray-400">Manual and monthly backups are stored in `/backups/` and can only be downloaded through authenticated admin requests.</p>
                </div>
            </div>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-800">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-4 py-3">Filename</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Size</th>
                            <th class="px-4 py-3">Created By</th>
                            <th class="px-4 py-3">Created At</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 text-sm text-gray-300">
                        <?php if ($backups === []): ?>
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">No backups created yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($backups as $backup): ?>
                                <tr>
                                    <td class="px-4 py-4 font-medium text-white"><?= htmlspecialchars((string) ($backup['filename'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-4 py-4 capitalize"><?= htmlspecialchars((string) ($backup['backup_type'] ?? 'manual'), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-4 py-4"><?= htmlspecialchars($formatBytes((int) ($backup['file_size'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-4 py-4"><?= htmlspecialchars((string) ($backup['created_by_name'] ?? 'System'), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-4 py-4"><?= htmlspecialchars((string) ($backup['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-4 py-4 text-right">
                                                        <a href="<?= htmlspecialchars(app_url('admin-panel/modules/settings/download_backup.php?id=' . (int) ($backup['id'] ?? 0)), ENT_QUOTES, 'UTF-8') ?>" class="inline-flex rounded-lg bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-700">
                                            Download
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="glass-card rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white">Recent Activity Logs</h2>
            <p class="mt-2 text-sm text-gray-400">This audit trail records sign-ins, profile changes, backup activity, and system settings updates.</p>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-800">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-4 py-3">Action</th>
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Resource</th>
                            <th class="px-4 py-3">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 text-sm text-gray-300">
                        <?php if ($activityLogs === []): ?>
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">No activity logged yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($activityLogs as $log): ?>
                                <tr>
                                    <td class="px-4 py-4">
                                        <p class="font-medium text-white"><?= htmlspecialchars((string) ($log['action'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="mt-1 text-xs text-gray-500"><?= htmlspecialchars((string) ($log['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                                    </td>
                                    <td class="px-4 py-4"><?= htmlspecialchars((string) ($log['user_name'] ?? 'System'), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-4 py-4"><?= htmlspecialchars((string) ($log['resource_type'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-4 py-4"><?= htmlspecialchars((string) ($log['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>

