<?php include_once dirname(__DIR__, 3) . '/includes/header.php'; ?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Permission Management</h1>
                <p class="text-gray-400">Maintain the permission catalog used by RBAC checks.</p>
            </div>
            <a href="index.php?action=create" class="rounded-xl bg-indigo-600 px-4 py-3 font-medium text-white hover:bg-indigo-700">Add Permission</a>
        </div>
    </header>
    <div class="flex-1 overflow-auto p-6 space-y-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Total Permissions</p>
                <p class="mt-2 text-3xl font-bold text-white"><?= count($permissions) ?></p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Admin Role</p>
                <p class="mt-2 text-lg font-semibold text-emerald-300">Has all core permissions</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Protected Catalog</p>
                <p class="mt-2 text-lg font-semibold text-indigo-300">Auto-synced on page load</p>
            </div>
        </div>

        <div class="glass-card overflow-hidden rounded-2xl">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-800/70 text-left text-xs uppercase tracking-wide text-gray-400">
                    <tr><th class="px-6 py-4">Permission</th><th class="px-6 py-4">Module</th><th class="px-6 py-4">Usage</th><th class="px-6 py-4 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php foreach ($permissions as $item): ?>
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-medium text-white"><?= htmlspecialchars((string) $item['name'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="text-sm text-gray-400"><?= htmlspecialchars((string) $item['slug'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="mt-1 text-xs text-gray-500"><?= htmlspecialchars((string) ($item['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                            </td>
                            <td class="px-6 py-4 text-gray-300"><?= htmlspecialchars((string) $item['module'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-6 py-4 text-gray-300"><?= (int) $item['role_count'] ?> roles, <?= (int) $item['user_override_count'] ?> overrides</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="index.php?action=edit&id=<?= (int) $item['id'] ?>" class="rounded-lg bg-blue-600/15 px-3 py-2 text-sm text-blue-300">Edit</a>
                                    <form method="post" action="index.php?action=delete" onsubmit="return confirm('Delete this permission?');">
                                        <input type="hidden" name="_token" value="<?= htmlspecialchars(\App\Core\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="permission_id" value="<?= (int) $item['id'] ?>">
                                        <button class="rounded-lg bg-red-600/15 px-3 py-2 text-sm text-red-300">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include_once dirname(__DIR__, 3) . '/includes/footer.php'; ?>
