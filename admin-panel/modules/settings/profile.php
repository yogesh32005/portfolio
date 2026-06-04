<?php
declare(strict_types=1);

use App\Core\Csrf;

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('access_admin_panel');
$repository = admin_repository();

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) {
        \App\Core\Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed. Please retry.']);
        header('Location: profile.php', true, 302);
        exit;
    }

    try {
        $payload = $_POST;
        if (isset($_FILES['avatar_file']) && is_array($_FILES['avatar_file']) && (int) ($_FILES['avatar_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $payload['avatar_url'] = (new \App\Services\AdminFileUploadService())->uploadImage($_FILES['avatar_file'], 'avatars');
        }

        $repository->updateAdminProfile((int) $adminUser['id'], $payload);
        \App\Core\Flash::set('admin_flash', ['type' => 'success', 'message' => 'Profile updated successfully.']);
        header('Location: profile.php', true, 302);
        exit;
    } catch (Throwable $exception) {
        \App\Core\Flash::set('admin_flash', ['type' => 'error', 'message' => $exception->getMessage()]);
        header('Location: profile.php', true, 302);
        exit;
    }
}

$currentAdmin = $repository->findUser((int) $adminUser['id']) ?? $adminUser;
$adminNavigationKey = 'profile';

include_once dirname(__DIR__, 2) . '/includes/header.php';

$adminUser = is_array($currentAdmin ?? null) ? $currentAdmin : [];
$avatarUrl = !empty($adminUser['avatar_url'])
    ? (string) $adminUser['avatar_url']
    : 'https://ui-avatars.com/api/?name=' . rawurlencode((string) ($adminUser['full_name'] ?? 'Admin User')) . '&background=6366f1&color=fff';
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Profile</h1>
            <p class="text-gray-400">Manage your admin identity, avatar, contact details, and password from one place.</p>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6">
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

            <section class="glass-card rounded-2xl p-6">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center">
                    <img src="<?= htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Profile avatar" class="h-24 w-24 rounded-2xl border-2 border-indigo-500 object-cover">
                    <div class="flex-1">
                        <h2 class="text-lg font-semibold text-white">Profile Identity</h2>
                        <p class="mt-2 text-sm text-gray-400">Upload a profile image and keep the account information used for admin access up to date.</p>
                    </div>
                    <div class="w-full lg:w-80">
                        <label class="mb-2 block text-sm font-medium text-gray-300">Profile Image</label>
                        <input type="file" name="avatar_file" accept=".jpg,.jpeg,.png,.webp,.gif" class="w-full rounded-xl border border-dashed border-gray-600 bg-gray-800 px-4 py-3 text-sm text-gray-300 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white">
                        <p class="mt-2 text-xs text-gray-500">Accepted formats: JPG, PNG, WEBP, GIF. Max 5MB.</p>
                    </div>
                </div>
            </section>

            <section class="glass-card rounded-2xl p-6">
                <h2 class="mb-4 text-lg font-semibold text-white">Admin Details</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Full Name</label>
                        <input name="full_name" value="<?= htmlspecialchars((string) ($adminUser['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars((string) ($adminUser['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Phone</label>
                        <input name="phone" value="<?= htmlspecialchars((string) ($adminUser['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Location</label>
                        <input name="location" value="<?= htmlspecialchars((string) ($adminUser['location'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-300">Bio</label>
                        <textarea name="bio" rows="4" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"><?= htmlspecialchars((string) ($adminUser['bio'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Website</label>
                        <input type="url" name="website" value="<?= htmlspecialchars((string) ($adminUser['website'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">GitHub Profile</label>
                        <input type="url" name="github_url" value="<?= htmlspecialchars((string) ($adminUser['github_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">LinkedIn Profile</label>
                        <input type="url" name="linkedin_url" value="<?= htmlspecialchars((string) ($adminUser['linkedin_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Twitter Profile</label>
                        <input type="url" name="twitter_url" value="<?= htmlspecialchars((string) ($adminUser['twitter_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-gray-300">Instagram Profile</label>
                        <input type="url" name="instagram_url" value="<?= htmlspecialchars((string) ($adminUser['instagram_url'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </section>

            <section class="glass-card rounded-2xl p-6">
                <h2 class="mb-4 text-lg font-semibold text-white">Change Password</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Current Password</label>
                        <input type="password" name="current_password" autocomplete="current-password" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">New Password</label>
                        <input type="password" name="password" autocomplete="new-password" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-300">Confirm New Password</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <p class="mt-3 text-xs text-gray-500">Leave the password fields empty if you do not want to change your password.</p>
            </section>

            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 font-medium text-white hover:bg-indigo-700">Save Profile</button>
            </div>
        </form>
    </div>
</div>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>

