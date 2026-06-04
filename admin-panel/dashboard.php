<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/rbac.php';

$adminUser = require_admin_permission('access_admin_panel');
$dashboardModel = new \App\Models\Admin\AdminDashboardModel();
$dashboardStats = admin_repository()->getDashboardStats();
$adminStats = $dashboardStats;
$adminPostCount = count(admin_repository()->getPosts());
$recentProjects = array_slice(admin_repository()->getProjects(), 0, 4);
$recentMessages = array_slice(admin_repository()->getMessages(), 0, 4);
$rbacOverview = $dashboardModel->rbacOverview();
$adminNavigationKey = 'dashboard';
$csrfToken = \App\Core\Csrf::token();

include_once __DIR__ . '/includes/header.php';
?>




<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-hidden">
    <!-- Top Header -->
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Dashboard Overview</h1>
                <p class="text-gray-400">Welcome back, <?= htmlspecialchars((string) $adminUser['full_name'], ENT_QUOTES, 'UTF-8') ?>. Here's what's happening today.</p>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Search -->
                <div class="relative">
                    <input type="text" placeholder="Search..."
                        class="bg-gray-800 border border-gray-700 rounded-xl px-4 py-2 pl-10 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 w-64">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
                </div>

                <!-- Notifications -->
                <div class="relative">
                    <button
                        id="notificationsToggle"
                        class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-gray-700 transition-colors">
                        <i class="fas fa-bell text-gray-400"></i>
                    </button>
                    <span
                        id="notificationsBadge"
                        class="absolute -top-1 -right-1 hidden min-w-5 h-5 px-1 bg-red-500 text-white text-[10px] rounded-full border-2 border-gray-900 flex items-center justify-center"></span>
                    <div id="notificationsMenu" class="hidden absolute right-0 mt-3 w-96 glass-card rounded-2xl border border-gray-700 shadow-2xl z-50">
                        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-700">
                            <div>
                                <h3 class="font-semibold text-white">Notifications</h3>
                                <p class="text-xs text-gray-400">Recent admin alerts</p>
                            </div>
                            <button id="refreshNotificationsButton" type="button" class="text-sm text-indigo-300 hover:text-indigo-200">Refresh</button>
                        </div>
                        <div id="notificationsList" class="max-h-96 overflow-auto divide-y divide-gray-800">
                            <div class="px-4 py-6 text-sm text-gray-400">Loading notifications...</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <a href="<?= htmlspecialchars(app_url('admin-panel/modules/certificates/index.php'), ENT_QUOTES, 'UTF-8') ?>"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-xl hover:bg-indigo-700 transition-colors flex items-center space-x-2">
                    <i class="fas fa-plus"></i>
                    <span>New Certificate</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Dashboard Content -->
    <div class="flex-1 overflow-auto p-6 space-y-6">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Visitors -->
            <div class="glass-card rounded-2xl p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-sm">Total Visitors</p>
                        <p class="text-3xl font-bold mt-2"><?= number_format((int) $dashboardStats['messages'] + (int) $dashboardStats['projects'] * 10) ?></p>
                        <p class="text-green-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> 12% this month
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-blue-500/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-users text-blue-500 text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Projects -->
            <div class="glass-card rounded-2xl p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-sm">Total Projects</p>
                        <p class="text-3xl font-bold mt-2"><?= (int) $dashboardStats['projects'] ?></p>
                        <p class="text-green-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-plus mr-1"></i> 2 new
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-green-500/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-project-diagram text-green-500 text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div class="glass-card rounded-2xl p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-sm">New Messages</p>
                        <p class="text-3xl font-bold mt-2"><?= (int) $dashboardStats['messages'] ?></p>
                        <p class="text-yellow-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-clock mr-1"></i> <?= (int) $dashboardStats['unread_messages'] ?> unread
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-yellow-500/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-envelope text-yellow-500 text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Certificates -->
            <div class="glass-card rounded-2xl p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-400 text-sm">Certificates</p>
                        <p class="text-3xl font-bold mt-2"><?= (int) ($dashboardStats['certificates'] ?? 0) ?></p>
                        <p class="text-amber-400 text-sm mt-2 flex items-center">
                            <i class="fas fa-certificate mr-1"></i> <?= (int) ($dashboardStats['published_certificates'] ?? 0) ?> published
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-amber-500/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-certificate text-amber-500 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- RBAC Overview -->
        <div class="glass-card rounded-2xl p-6">
            <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-lg font-semibold">RBAC Overview</h3>
                    <p class="text-sm text-gray-400">Roles, permissions, and access assignments currently active in the admin panel.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <?php if (hasPermission((int) $adminUser['id'], 'manage_roles')): ?>
                    <a href="<?= htmlspecialchars(app_url('admin-panel/modules/RoleManagement/index.php'), ENT_QUOTES, 'UTF-8') ?>" class="rounded-lg bg-fuchsia-600/20 px-3 py-2 text-sm text-fuchsia-200 hover:bg-fuchsia-600/30">Manage Roles</a>
                    <?php endif; ?>
                    <?php if (hasPermission((int) $adminUser['id'], 'manage_permissions')): ?>
                    <a href="<?= htmlspecialchars(app_url('admin-panel/modules/PermissionManagement/index.php'), ENT_QUOTES, 'UTF-8') ?>" class="rounded-lg bg-lime-600/20 px-3 py-2 text-sm text-lime-200 hover:bg-lime-600/30">Manage Permissions</a>
                    <?php endif; ?>
                    <?php if (hasPermission((int) $adminUser['id'], 'manage_users')): ?>
                    <a href="<?= htmlspecialchars(app_url('admin-panel/modules/UserManagement/index.php'), ENT_QUOTES, 'UTF-8') ?>" class="rounded-lg bg-emerald-600/20 px-3 py-2 text-sm text-emerald-200 hover:bg-emerald-600/30">User RBAC</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
                <div class="rounded-xl bg-gray-800/60 p-4">
                    <p class="text-sm text-gray-400">Roles</p>
                    <p class="mt-2 text-3xl font-bold"><?= (int) ($rbacOverview['counts']['roles'] ?? 0) ?></p>
                </div>
                <div class="rounded-xl bg-gray-800/60 p-4">
                    <p class="text-sm text-gray-400">Permissions</p>
                    <p class="mt-2 text-3xl font-bold"><?= (int) ($rbacOverview['counts']['permissions'] ?? 0) ?></p>
                </div>
                <div class="rounded-xl bg-gray-800/60 p-4">
                    <p class="text-sm text-gray-400">User Roles</p>
                    <p class="mt-2 text-3xl font-bold"><?= (int) ($rbacOverview['counts']['user_roles'] ?? 0) ?></p>
                </div>
                <div class="rounded-xl bg-gray-800/60 p-4">
                    <p class="text-sm text-gray-400">Role Grants</p>
                    <p class="mt-2 text-3xl font-bold"><?= (int) ($rbacOverview['counts']['role_permissions'] ?? 0) ?></p>
                </div>
                <div class="rounded-xl bg-gray-800/60 p-4">
                    <p class="text-sm text-gray-400">User Overrides</p>
                    <p class="mt-2 text-3xl font-bold"><?= (int) ($rbacOverview['counts']['user_overrides'] ?? 0) ?></p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
                <div class="rounded-xl bg-gray-800/40 p-4">
                    <h4 class="font-semibold text-white">Admin Role Coverage</h4>
                    <p class="mt-2 text-sm text-gray-400">The admin role currently has</p>
                    <p class="mt-2 text-2xl font-bold text-emerald-300"><?= (int) ($rbacOverview['admin_role']['permission_count'] ?? 0) ?> permissions</p>
                </div>
                <div class="rounded-xl bg-gray-800/40 p-4 xl:col-span-2">
                    <h4 class="font-semibold text-white">Role Summary</h4>
                    <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                        <?php foreach (($rbacOverview['roles'] ?? []) as $role): ?>
                        <div class="rounded-lg border border-gray-700 p-3">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-white"><?= htmlspecialchars((string) $role['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="text-xs text-gray-400"><?= htmlspecialchars((string) $role['slug'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <p class="mt-2 text-sm text-gray-400"><?= (int) $role['user_count'] ?> users, <?= (int) $role['permission_count'] ?> permissions</p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <h4 class="mb-3 font-semibold text-white">Active Permission Catalog</h4>
                <div class="flex flex-wrap gap-2">
                    <?php foreach (($rbacOverview['permissions'] ?? []) as $permission): ?>
                    <span class="rounded-full bg-indigo-500/15 px-3 py-1 text-xs text-indigo-200" title="<?= htmlspecialchars((string) $permission['module'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars((string) $permission['slug'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Visitors Chart -->
            <div class="glass-card rounded-2xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">Website Analytics</h3>
                    <select class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-1 text-sm text-white">
                        <option>Last 7 days</option>
                        <option>Last 30 days</option>
                        <option>Last 90 days</option>
                    </select>
                </div>
                <div class="h-80">
                    <canvas id="analyticsChart"></canvas>
                </div>
            </div>

            <!-- Projects Progress -->
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-lg font-semibold mb-6">Projects Progress</h3>
                <div class="space-y-6">
                    <?php foreach ($recentProjects as $index => $project): ?>
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span><?= htmlspecialchars((string) $project['title'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="text-green-400"><?= (int) $project['progress'] ?>%</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: <?= (int) $project['progress'] ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Quick Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Activity -->
            <div class="glass-card rounded-2xl p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold mb-6">Recent Activity</h3>
                <div class="space-y-4">
                    <?php foreach ($recentMessages as $message): ?>
                    <div class="flex items-center space-x-4 p-3 bg-gray-800/50 rounded-xl">
                        <div class="w-10 h-10 bg-yellow-500/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-envelope text-yellow-500"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium">New message received</p>
                            <p class="text-gray-400 text-xs">From <?= htmlspecialchars((string) $message['name'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $message['created_at'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <span class="bg-yellow-500/20 text-yellow-400 text-xs px-2 py-1 rounded-full">Message</span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-lg font-semibold mb-6">Quick Stats</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-eye text-blue-500 text-sm"></i>
                            </div>
                        <span class="text-sm">Page Views</span>
                        </div>
                        <span class="font-semibold"><?= number_format((int) $dashboardStats['projects'] * 100) ?></span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-download text-green-500 text-sm"></i>
                            </div>
                        <span class="text-sm">Published Certificates</span>
                        </div>
                        <span class="font-semibold"><?= (int) ($dashboardStats['published_certificates'] ?? 0) ?></span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-share text-purple-500 text-sm"></i>
                            </div>
                        <span class="text-sm">Shares</span>
                        </div>
                        <span class="font-semibold"><?= (int) $dashboardStats['users'] ?></span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-800/50 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-red-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-heart text-red-500 text-sm"></i>
                            </div>
                        <span class="text-sm">Likes</span>
                        </div>
                        <span class="font-semibold"><?= (int) $dashboardStats['testimonials'] ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>
</div>



<?php
include_once __DIR__ . '/includes/footer.php';
?>
<script>
const notificationsToggle = document.getElementById('notificationsToggle');
const notificationsMenu = document.getElementById('notificationsMenu');
const notificationsList = document.getElementById('notificationsList');
const notificationsBadge = document.getElementById('notificationsBadge');
const refreshNotificationsButton = document.getElementById('refreshNotificationsButton');
const notificationCsrfToken = <?= json_encode($csrfToken) ?>;

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatNotificationDate(value) {
    const parsed = new Date(String(value).replace(' ', 'T'));
    if (Number.isNaN(parsed.getTime())) {
        return value;
    }

    return parsed.toLocaleString('en-IN', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function renderNotifications(payload) {
    const count = Number(payload.count || 0);
    const items = Array.isArray(payload.notifications) ? payload.notifications : [];

    if (count > 0) {
        notificationsBadge.textContent = String(count);
        notificationsBadge.classList.remove('hidden');
    } else {
        notificationsBadge.classList.add('hidden');
    }

    if (items.length === 0) {
        notificationsList.innerHTML = '<div class="px-4 py-6 text-sm text-gray-400">No notifications right now.</div>';
        return;
    }

    notificationsList.innerHTML = items.map((item) => `
        <div class="px-4 py-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-white">${escapeHtml(item.title)}</p>
                    <p class="mt-1 text-sm text-gray-300">${escapeHtml(item.body)}</p>
                    <p class="mt-2 text-xs text-gray-500">${escapeHtml(formatNotificationDate(item.created_at))}</p>
                </div>
                ${Number(item.is_read) === 0 ? `<button type="button" class="mark-notification-read rounded-lg bg-indigo-600/15 px-3 py-2 text-xs text-indigo-300 hover:bg-indigo-600/25" data-id="${Number(item.id)}">Mark read</button>` : '<span class="text-xs text-gray-500">Read</span>'}
            </div>
        </div>
    `).join('');
}

async function loadNotifications() {
    notificationsList.innerHTML = '<div class="px-4 py-6 text-sm text-gray-400">Loading notifications...</div>';

    const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/get_notifications.php'), ENT_QUOTES, 'UTF-8') ?>', {
        headers: {
            'Accept': 'application/json'
        }
    });
    const payload = await response.json();

    if (!response.ok || !payload.success) {
        throw new Error(payload.message || 'Unable to load notifications.');
    }

    renderNotifications(payload);
}

async function markNotificationRead(notificationId) {
    const formData = new FormData();
    formData.append('_token', notificationCsrfToken);
    formData.append('action', 'mark_read');
    formData.append('notification_id', String(notificationId));

    const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/notification_action.php'), ENT_QUOTES, 'UTF-8') ?>', {
        method: 'POST',
        body: formData
    });
    const payload = await response.json();

    if (!response.ok || !payload.success) {
        throw new Error(payload.message || 'Unable to update notification.');
    }

    await loadNotifications();
}

notificationsToggle?.addEventListener('click', async () => {
    notificationsMenu.classList.toggle('hidden');

    if (!notificationsMenu.classList.contains('hidden')) {
        try {
            await loadNotifications();
        } catch (error) {
            notificationsList.innerHTML = `<div class="px-4 py-6 text-sm text-red-300">${escapeHtml(error.message)}</div>`;
        }
    }
});

refreshNotificationsButton?.addEventListener('click', async () => {
    try {
        await loadNotifications();
    } catch (error) {
        notificationsList.innerHTML = `<div class="px-4 py-6 text-sm text-red-300">${escapeHtml(error.message)}</div>`;
    }
});

notificationsList?.addEventListener('click', async (event) => {
    const button = event.target.closest('.mark-notification-read');
    if (!button) {
        return;
    }

    try {
        await markNotificationRead(button.dataset.id);
    } catch (error) {
        notificationsList.innerHTML = `<div class="px-4 py-6 text-sm text-red-300">${escapeHtml(error.message)}</div>`;
    }
});

document.addEventListener('click', (event) => {
    if (!notificationsMenu || notificationsMenu.classList.contains('hidden')) {
        return;
    }

    if (!event.target.closest('#notificationsToggle') && !event.target.closest('#notificationsMenu')) {
        notificationsMenu.classList.add('hidden');
    }
});

loadNotifications().catch(() => {});
</script>



