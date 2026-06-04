<?php

use App\Controllers\AboutController;
use App\Controllers\Admin\BlogController as AdminBlogController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\MessagesController as AdminMessagesController;
use App\Controllers\Admin\ProjectsController as AdminProjectsController;
use App\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Controllers\Admin\SkillsController as AdminSkillsController;
use App\Controllers\Admin\TestimonialsController as AdminTestimonialsController;
use App\Controllers\Admin\UsersController as AdminUsersController;
use App\Controllers\AdminAuthController;
use App\Controllers\ContactController;
use App\Controllers\HomeController;
use App\Controllers\ProductController;
use App\Middleware\AdminAuthMiddleware;
use App\Middleware\AdminCsrfMiddleware;
use App\Middleware\AdminGuestMiddleware;

$router->get('/', [HomeController::class, 'index']);
$router->get('/products', [ProductController::class, 'index']);
$router->get('/products/{slug}', [ProductController::class, 'show']);
$router->get('/about', [AboutController::class, 'index']);
$router->get('/contact', [ContactController::class, 'index']);
$router->get('/portfolio', [HomeController::class, 'index']);
$router->get('/demo', [HomeController::class, 'index']);

$router->get('/admin', [AdminAuthController::class, 'redirectToPanel']);

$adminRoutePrefixes = ['/admin-panel'];

foreach ($adminRoutePrefixes as $adminPrefix) {
    $router->get($adminPrefix . '/login', [AdminAuthController::class, 'showLogin'], [AdminGuestMiddleware::class]);
    $router->post($adminPrefix . '/login', [AdminAuthController::class, 'login'], [AdminGuestMiddleware::class]);
    echo "Registered admin routes for prefix: $adminPrefix\n";
}

$router->post('/refresh-token', [AdminAuthController::class, 'refresh']);

foreach ($adminRoutePrefixes as $adminPrefix) {
    $router->post($adminPrefix . '/logout', [AdminAuthController::class, 'logout'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->get($adminPrefix . '/dashboard', [AdminDashboardController::class, 'index'], [AdminAuthMiddleware::class]);
    $router->get($adminPrefix . '/notifications', [AdminDashboardController::class, 'notifications'], [AdminAuthMiddleware::class]);
    $router->post($adminPrefix . '/notifications/action', [AdminDashboardController::class, 'notificationAction'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);

    $router->get($adminPrefix . '/projects', [AdminProjectsController::class, 'index'], [AdminAuthMiddleware::class]);
    $router->get($adminPrefix . '/projects/data', [AdminProjectsController::class, 'data'], [AdminAuthMiddleware::class]);
    $router->post($adminPrefix . '/projects/store', [AdminProjectsController::class, 'store'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->post($adminPrefix . '/projects/update', [AdminProjectsController::class, 'update'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->post($adminPrefix . '/projects/delete', [AdminProjectsController::class, 'delete'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);

    $router->get($adminPrefix . '/blog', [AdminBlogController::class, 'index'], [AdminAuthMiddleware::class]);
    $router->get($adminPrefix . '/blog/data', [AdminBlogController::class, 'data'], [AdminAuthMiddleware::class]);
    $router->post($adminPrefix . '/blog/store', [AdminBlogController::class, 'store'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->post($adminPrefix . '/blog/update', [AdminBlogController::class, 'update'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->post($adminPrefix . '/blog/delete', [AdminBlogController::class, 'delete'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);

    $router->get($adminPrefix . '/messages', [AdminMessagesController::class, 'index'], [AdminAuthMiddleware::class]);
    $router->post($adminPrefix . '/messages/action', [AdminMessagesController::class, 'action'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);

    $router->get($adminPrefix . '/users', [AdminUsersController::class, 'index'], [AdminAuthMiddleware::class]);
    $router->get($adminPrefix . '/users/data', [AdminUsersController::class, 'data'], [AdminAuthMiddleware::class]);
    $router->get($adminPrefix . '/users/show', [AdminUsersController::class, 'show'], [AdminAuthMiddleware::class]);
    $router->post($adminPrefix . '/users/store', [AdminUsersController::class, 'store'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->post($adminPrefix . '/users/update', [AdminUsersController::class, 'update'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->post($adminPrefix . '/users/delete', [AdminUsersController::class, 'delete'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);

    $router->get($adminPrefix . '/skills', [AdminSkillsController::class, 'index'], [AdminAuthMiddleware::class]);
    $router->get($adminPrefix . '/skills/data', [AdminSkillsController::class, 'data'], [AdminAuthMiddleware::class]);
    $router->post($adminPrefix . '/skills/store', [AdminSkillsController::class, 'store'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->post($adminPrefix . '/skills/update', [AdminSkillsController::class, 'update'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->post($adminPrefix . '/skills/delete', [AdminSkillsController::class, 'delete'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);

    $router->get($adminPrefix . '/testimonials', [AdminTestimonialsController::class, 'index'], [AdminAuthMiddleware::class]);

    $router->get($adminPrefix . '/profile', [AdminSettingsController::class, 'profile'], [AdminAuthMiddleware::class]);
    $router->post($adminPrefix . '/profile', [AdminSettingsController::class, 'profile'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->get($adminPrefix . '/settings', [AdminSettingsController::class, 'system'], [AdminAuthMiddleware::class]);
    $router->post($adminPrefix . '/settings', [AdminSettingsController::class, 'system'], [AdminAuthMiddleware::class, AdminCsrfMiddleware::class]);
    $router->get($adminPrefix . '/settings/backups/{id}/download', [AdminSettingsController::class, 'downloadBackup'], [AdminAuthMiddleware::class]);
}
