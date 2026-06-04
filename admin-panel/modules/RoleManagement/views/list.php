<?php include_once dirname(__DIR__, 3) . '/includes/header.php'; ?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Role Management</h1>
                <p class="text-gray-400">Manage RBAC roles and their permissions.</p>
            </div>
            <a href="index.php?action=create" class="rounded-xl bg-indigo-600 px-4 py-3 font-medium text-white hover:bg-indigo-700">Add Role</a>
        </div>
    </header>
    <div class="flex-1 overflow-auto p-6">
        <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
            <?php foreach ($roles as $item): ?>
                <article class="glass-card rounded-2xl p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-white"><?= htmlspecialchars((string) $item['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p class="text-sm text-gray-400"><?= htmlspecialchars((string) $item['slug'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <?php if (!empty($item['is_system'])): ?>
                            <span class="rounded-full bg-amber-500/15 px-3 py-1 text-xs font-semibold text-amber-300">System</span>
                        <?php endif; ?>
                    </div>
                    <p class="mt-4 text-sm text-gray-300"><?= htmlspecialchars((string) ($item['description'] ?? 'No description.'), ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <?php foreach ($item['permissions'] as $permission): ?>
                            <span class="rounded-full bg-indigo-500/15 px-3 py-1 text-xs text-indigo-200"><?= htmlspecialchars((string) $permission['slug'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endforeach; ?>
                        <?php if ($item['permissions'] === []): ?>
                            <span class="text-sm text-gray-500">No permissions assigned.</span>
                        <?php endif; ?>
                    </div>
                    <div class="mt-5 flex items-center justify-between text-sm text-gray-400">
                        <span><?= (int) $item['user_count'] ?> users</span>
                        <div class="flex gap-2">
                            <a href="index.php?action=edit&id=<?= (int) $item['id'] ?>" class="rounded-lg bg-blue-600/15 px-3 py-2 text-blue-300">Edit</a>
                            <?php if (empty($item['is_system'])): ?>
                                <form method="post" action="index.php?action=delete" onsubmit="return confirm('Delete this role?');">
                                    <input type="hidden" name="_token" value="<?= htmlspecialchars(\App\Core\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="role_id" value="<?= (int) $item['id'] ?>">
                                    <button class="rounded-lg bg-red-600/15 px-3 py-2 text-red-300">Delete</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php include_once dirname(__DIR__, 3) . '/includes/footer.php'; ?>
