<?php include_once dirname(__DIR__, 3) . '/includes/header.php'; ?>
<?php
$selectedRoles = array_map('intval', $user['role_ids'] ?? []);
$allowedPermissions = array_map('intval', $user['allowed_permission_ids'] ?? []);
$deniedPermissions = array_map('intval', $user['denied_permission_ids'] ?? []);
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <h1 class="text-2xl font-bold text-white">Manage User RBAC</h1>
        <p class="text-gray-400"><?= htmlspecialchars((string) $user['full_name'], ENT_QUOTES, 'UTF-8') ?> / <?= htmlspecialchars((string) $user['email'], ENT_QUOTES, 'UTF-8') ?></p>
    </header>
    <div class="flex-1 overflow-auto p-6">
        <form method="post" action="index.php?action=update" class="glass-card max-w-5xl rounded-2xl p-6 space-y-6">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(\App\Core\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
            <section>
                <h2 class="mb-3 text-lg font-semibold text-white">Roles</h2>
                <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                    <?php foreach ($roles as $role): ?>
                        <label class="rounded-xl border border-gray-700 bg-gray-800/70 p-4 text-sm text-gray-200">
                            <input type="checkbox" name="role_ids[]" value="<?= (int) $role['id'] ?>" <?= in_array((int) $role['id'], $selectedRoles, true) ? 'checked' : '' ?> class="mr-2">
                            <?= htmlspecialchars((string) $role['name'], ENT_QUOTES, 'UTF-8') ?>
                            <span class="block text-xs text-gray-500"><?= htmlspecialchars((string) $role['slug'], ENT_QUOTES, 'UTF-8') ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </section>
            <section>
                <h2 class="mb-3 text-lg font-semibold text-white">Direct Permission Overrides</h2>
                <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
                    <?php foreach ($permissions as $permission): ?>
                        <div class="rounded-xl border border-gray-700 bg-gray-800/70 p-4">
                            <p class="font-medium text-white"><?= htmlspecialchars((string) $permission['name'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="text-xs text-gray-500"><?= htmlspecialchars((string) $permission['module'], ENT_QUOTES, 'UTF-8') ?> / <?= htmlspecialchars((string) $permission['slug'], ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="mt-3 flex gap-4 text-sm">
                                <label class="text-emerald-300"><input type="checkbox" name="allow_permission_ids[]" value="<?= (int) $permission['id'] ?>" <?= in_array((int) $permission['id'], $allowedPermissions, true) ? 'checked' : '' ?>> Allow</label>
                                <label class="text-red-300"><input type="checkbox" name="deny_permission_ids[]" value="<?= (int) $permission['id'] ?>" <?= in_array((int) $permission['id'], $deniedPermissions, true) ? 'checked' : '' ?>> Deny</label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <div class="flex justify-end gap-3 border-t border-gray-700 pt-5">
                <a href="index.php" class="rounded-xl bg-gray-700 px-5 py-3 text-white">Cancel</a>
                <button class="rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white">Save Assignments</button>
            </div>
        </form>
    </div>
</div>
<?php include_once dirname(__DIR__, 3) . '/includes/footer.php'; ?>
