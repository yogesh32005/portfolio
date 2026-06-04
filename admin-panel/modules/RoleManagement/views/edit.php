<?php include_once dirname(__DIR__, 3) . '/includes/header.php'; ?>
<?php $selectedPermissionIds = array_map('intval', $role['permission_ids'] ?? []); $formAction = $formAction ?? 'index.php?action=update'; ?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <h1 class="text-2xl font-bold text-white"><?= empty($role['id']) ? 'Create Role' : 'Edit Role' ?></h1>
        <p class="text-gray-400">Assign permissions to this role.</p>
    </header>
    <div class="flex-1 overflow-auto p-6">
        <form method="post" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" class="glass-card max-w-4xl rounded-2xl p-6 space-y-5">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(\App\Core\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="role_id" value="<?= (int) ($role['id'] ?? 0) ?>">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm text-gray-300">Name</label>
                    <input name="name" required value="<?= htmlspecialchars((string) ($role['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white">
                </div>
                <div>
                    <label class="mb-2 block text-sm text-gray-300">Slug</label>
                    <input name="slug" value="<?= htmlspecialchars((string) ($role['slug'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white">
                </div>
            </div>
            <div>
                <label class="mb-2 block text-sm text-gray-300">Description</label>
                <textarea name="description" rows="3" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white"><?= htmlspecialchars((string) ($role['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div>
                <p class="mb-3 text-sm font-medium text-gray-300">Permissions</p>
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <?php foreach ($permissions as $permission): ?>
                        <label class="rounded-xl border border-gray-700 bg-gray-800/70 p-4 text-sm text-gray-200">
                            <input type="checkbox" name="permission_ids[]" value="<?= (int) $permission['id'] ?>" <?= in_array((int) $permission['id'], $selectedPermissionIds, true) ? 'checked' : '' ?> class="mr-2">
                            <?= htmlspecialchars((string) $permission['name'], ENT_QUOTES, 'UTF-8') ?>
                            <span class="block text-xs text-gray-500"><?= htmlspecialchars((string) $permission['module'], ENT_QUOTES, 'UTF-8') ?> / <?= htmlspecialchars((string) $permission['slug'], ENT_QUOTES, 'UTF-8') ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="flex justify-end gap-3 border-t border-gray-700 pt-5">
                <a href="index.php" class="rounded-xl bg-gray-700 px-5 py-3 text-white">Cancel</a>
                <button class="rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white">Save Role</button>
            </div>
        </form>
    </div>
</div>
<?php include_once dirname(__DIR__, 3) . '/includes/footer.php'; ?>
