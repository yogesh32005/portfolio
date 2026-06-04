<?php include_once dirname(__DIR__, 3) . '/includes/header.php'; ?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div>
            <h1 class="text-2xl font-bold text-white">User RBAC Management</h1>
            <p class="text-gray-400">Assign roles and direct permission overrides without changing user profile data.</p>
        </div>
    </header>
    <div class="flex-1 overflow-auto p-6">
        <div class="glass-card overflow-hidden rounded-2xl">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-800/70 text-left text-xs uppercase tracking-wide text-gray-400">
                    <tr><th class="px-6 py-4">User</th><th class="px-6 py-4">Roles</th><th class="px-6 py-4">Direct Overrides</th><th class="px-6 py-4 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <?php foreach ($users as $item): ?>
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-medium text-white"><?= htmlspecialchars((string) $item['full_name'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="text-sm text-gray-400"><?= htmlspecialchars((string) $item['email'], ENT_QUOTES, 'UTF-8') ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <?php foreach ($item['roles'] as $role): ?>
                                        <span class="rounded-full bg-indigo-500/15 px-3 py-1 text-xs text-indigo-200"><?= htmlspecialchars((string) $role['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-300"><?= count($item['permission_overrides']) ?> overrides</td>
                            <td class="px-6 py-4 text-right"><a href="index.php?action=edit&id=<?= (int) $item['id'] ?>" class="rounded-lg bg-blue-600/15 px-3 py-2 text-sm text-blue-300">Manage RBAC</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include_once dirname(__DIR__, 3) . '/includes/footer.php'; ?>
