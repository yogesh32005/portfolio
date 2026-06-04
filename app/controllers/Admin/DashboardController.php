<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Models\Admin\AdminDashboardModel;
use RuntimeException;

class DashboardController extends BaseAdminController
{
    public function index(Request $request): void
    {
        $model = new AdminDashboardModel();

        $this->renderAdmin('admin/dashboard', [
            'dashboardStats' => $model->dashboardStats(),
            'recentMessages' => $model->recentMessages(),
            'recentProjects' => $model->recentProjects(),
            'rbacOverview' => $model->rbacOverview(),
            'csrfToken' => \App\Core\Csrf::token(),
        ], 'dashboard');
    }

    public function notifications(Request $request): void
    {
        $model = new AdminDashboardModel();
        $userId = (int) (Auth::id() ?? 0);

        $this->json(true, 'Notifications loaded.', [
            'count' => $model->unreadNotificationCount($userId),
            'notifications' => $model->notificationsForUser($userId),
        ]);
    }

    public function notificationAction(Request $request): void
    {
        if ($request->method() !== 'POST') {
            $this->json(false, 'Invalid request method.', null, 405);
        }

        if (!Csrf::validate((string) $request->input('_token'))) {
            $this->json(false, 'Security validation failed. Please refresh and try again.', null, 422);
        }

        $notificationId = (int) $request->input('notification_id', 0);
        if ((string) $request->input('action') !== 'mark_read' || $notificationId < 1) {
            $this->json(false, 'Invalid notification action.', null, 422);
        }

        (new AdminDashboardModel())->markNotificationRead($notificationId, (int) (Auth::id() ?? 0));
        $this->json(true, 'Notification marked as read.');
    }
}
