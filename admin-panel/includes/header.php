<?php

declare(strict_types=1);

require_once __DIR__ . '/rbac.php';

use App\Core\Flash;

$adminUser = is_array($adminUser ?? null) ? $adminUser : require_admin_auth();
$adminStats = is_array($adminStats ?? null) ? $adminStats : admin_repository()->getDashboardStats();
$adminPostCount = (int) ($adminPostCount ?? count(admin_repository()->getPosts()));
$activePage = $adminNavigationKey ?? 'dashboard';
$adminFlash = $adminFlash ?? Flash::get('admin_flash');
$adminAvatar = !empty($adminUser['avatar_url'])
    ? (string) $adminUser['avatar_url']
    : 'https://ui-avatars.com/api/?name=' . rawurlencode((string) ($adminUser['full_name'] ?? 'Admin User')) . '&background=6366f1&color=fff';
$adminUserId = (int) ($adminUser['id'] ?? 0);
$canManageProjects = hasPermission($adminUserId, 'manage_projects');
$canManageBlog = hasPermission($adminUserId, 'manage_blog');
$canManageMessages = hasPermission($adminUserId, 'manage_messages');
$canManageTestimonials = hasPermission($adminUserId, 'manage_testimonials');
$canManageUsers = hasPermission($adminUserId, 'manage_users');
$canManageSettings = hasPermission($adminUserId, 'manage_settings');
$canManageSkills = hasPermission($adminUserId, 'manage_skills');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Yogesh Mishra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet"
        href="<?= htmlspecialchars(app_url('admin-panel/assets/css/style.css'), ENT_QUOTES, 'UTF-8') ?>">
    <script src="<?= htmlspecialchars(app_url('admin-panel/assets/js/script.js'), ENT_QUOTES, 'UTF-8') ?>"></script>

</head>

<body class="bg-gray-900 text-white font-sans overflow-hidden">
    <?php if ($adminFlash): ?>
        <script>
            window.addEventListener('load', function () {
                alert(<?= json_encode((string) $adminFlash['message']) ?>);
            });
        </script>
    <?php endif; ?>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-80 flex flex-col border-r border-gray-700">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-600">
                <div class="flex items-center space-x-4">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-cog text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">Admin Panel</h1>
                        <p class="text-gray-400 text-sm">Yogesh Mishra Portfolio</p>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            <div class="p-2 border-b border-gray-700">
                <div class="flex items-center space-x-4">
                    <img src="<?= htmlspecialchars($adminAvatar, ENT_QUOTES, 'UTF-8') ?>" alt="Admin"
                        class="w-12 h-12 rounded-xl border-2 border-indigo-500">
                    <div>
                        <p class="font-semibold">
                            <?= htmlspecialchars((string) $adminUser['full_name'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <p class="text-gray-400 text-sm">
                            <?= htmlspecialchars(ucfirst((string) $adminUser['role']), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->


            <?php

            function navItem($url, $icon, $label, $activePage, $pageKey, $badge = null, $badgeColor = 'blue')
            {
                $isActive = $activePage === $pageKey ? 'active' : '';
                $badgeClass = 'badge-' . $badgeColor;
                ?>

                <a href="<?= htmlspecialchars(app_url($url), ENT_QUOTES, 'UTF-8') ?>"
                    class="<?= $isActive ?> nav-item flex items-center justify-between p-4 rounded-xl">

                    <!-- LEFT -->
                    <div class="flex items-center space-x-4">
                        <i class="<?= $icon ?> w-6"></i>
                        <span><?= $label ?></span>
                    </div>

                    <!-- RIGHT BADGE -->
                    <?php if ($badge !== null): ?>
                        <span class="badge <?= $badgeClass ?>">
                            <?= (int) $badge ?>
                        </span>
                    <?php endif; ?>
                </a>
                <?php
            }
            ?>

            <nav class="flex-1 p-6 space-y-2 overflow-auto">

                <?php
                navItem(
                    'admin-panel/dashboard.php',
                    'fas fa-tachometer-alt text-indigo-400',
                    'Dashboard',
                    $activePage,
                    'dashboard'
                );
                ?>

                <?php if ($canManageProjects): ?>
                    <?php navItem(
                        'admin-panel/modules/projects/index.php',
                        'fas fa-project-diagram text-blue-400',
                        'Projects',
                        $activePage,
                        'projects',
                        $adminStats['projects'],
                        'blue'
                    ); ?>

                    <?php navItem(
                        'admin-panel/modules/certificates/index.php',
                        'fas fa-certificate text-amber-400',
                        'Certificates',
                        $activePage,
                        'certificates',
                        $adminStats['certificates'] ?? 0,
                        'yellow'
                    ); ?>
                <?php endif; ?>

                <?php if ($canManageBlog): ?>
                    <?php navItem(
                        'admin-panel/modules/blog/index.php',
                        'fas fa-blog text-green-400',
                        'Blog Posts',
                        $activePage,
                        'blog',
                        $adminPostCount,
                        'green'
                    ); ?>
                <?php endif; ?>

                <?php if ($canManageMessages): ?>
                    <?php navItem(
                        'admin-panel/modules/messages/index.php',
                        'fas fa-envelope text-yellow-400',
                        'Messages',
                        $activePage,
                        'messages',
                        $adminStats['unread_messages'],
                        'yellow'
                    ); ?>
                <?php endif; ?>

                <?php if ($canManageTestimonials): ?>
                    <?php navItem(
                        'admin-panel/modules/testimonials/index.php',
                        'fas fa-star text-purple-400',
                        'Testimonials',
                        $activePage,
                        'testimonials',
                        null,
                        'purple'
                    ); ?>
                <?php endif; ?>

                <?php if ($canManageUsers): ?>
                    <?php navItem(
                        'admin-panel/modules/users/index.php',
                        'fas fa-users text-pink-400',
                        'Users',
                        $activePage,
                        'users',
                        $adminStats['users'],
                        'red'
                    ); ?>
                <?php endif; ?>

                <?php navItem(
                    'admin-panel/modules/settings/profile.php',
                    'fas fa-user-circle text-gray-300',
                    'Profile',
                    $activePage,
                    'profile'
                ); ?>

                <?php if ($canManageSettings): ?>
                    <?php navItem(
                        'admin-panel/modules/settings/system_settings.php',
                        'fas fa-sliders-h text-orange-400',
                        'System Settings',
                        $activePage,
                        'system_settings'
                    ); ?>
                    <?php navItem(
                        'admin-panel/modules/content/index.php',
                        'fas fa-layer-group text-teal-400',
                        'Homepage Content',
                        $activePage,
                        'content'
                    ); ?>
                <?php endif; ?>

                <?php if ($canManageSkills): ?>
                    <?php navItem(
                        'admin-panel/modules/skills/index.php',
                        'fas fa-brain text-cyan-400',
                        'Skills',
                        $activePage,
                        'skills'
                    ); ?>
                <?php endif; ?>

                <?php if ($canManageUsers || hasPermission($adminUserId, 'manage_roles') || hasPermission($adminUserId, 'manage_permissions')): ?>
                    <div class="border-t border-gray-700 my-4"></div>
                <?php endif; ?>

                <?php if ($canManageUsers): ?>
                    <?php navItem(
                        'admin-panel/modules/UserManagement/index.php',
                        'fas fa-user-shield text-emerald-400',
                        'User RBAC',
                        $activePage,
                        'rbac_users'
                    ); ?>
                <?php endif; ?>

                <?php if (hasPermission($adminUserId, 'manage_roles')): ?>
                    <?php navItem(
                        'admin-panel/modules/RoleManagement/index.php',
                        'fas fa-id-badge text-fuchsia-400',
                        'Roles',
                        $activePage,
                        'rbac_roles'
                    ); ?>
                <?php endif; ?>

                <?php if (hasPermission($adminUserId, 'manage_permissions')): ?>
                    <?php navItem(
                        'admin-panel/modules/PermissionManagement/index.php',
                        'fas fa-key text-lime-400',
                        'Permissions',
                        $activePage,
                        'rbac_permissions'
                    ); ?>
                <?php endif; ?>

                <div class="border-t border-gray-700 my-4"></div>

                <!-- Logout -->
                <form action="<?= htmlspecialchars(app_url('admin-panel/auth/index.php'), ENT_QUOTES, 'UTF-8') ?>"
                    method="POST">
                    <input type="hidden" name="_token"
                        value="<?= htmlspecialchars(\App\Core\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit"
                        class="nav-item flex items-center space-x-4 p-4 rounded-xl text-red-400 hover:bg-red-500/20 w-full text-left">
                        <i class="fas fa-sign-out-alt w-6"></i>
                        <span>Logout</span>
                    </button>
                </form>

            </nav>



        </div>
