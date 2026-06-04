<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Rbac;
use App\Models\Admin\AdminPageModel;

abstract class BaseAdminController extends Controller
{
    protected string $permission = 'access_admin_panel';

    public function __construct()
    {
        Rbac::requirePermission($this->permission, $this->expectsJson());
    }

    protected function renderAdmin(string $view, array $data = [], string $activePage = 'dashboard'): void
    {
        $pageModel = new AdminPageModel();
        $adminUser = Auth::user() ?? [];

        $this->view($view, $data + [
            'adminUser' => $adminUser,
            'adminStats' => $pageModel->dashboardStats(),
            'adminPostCount' => $pageModel->postCount(),
            'adminNavigationKey' => $activePage,
        ], null);
    }

    protected function guardPermission(string $permission): void
    {
        Rbac::requirePermission($permission, $this->expectsJson());
    }

    private function expectsJson(): bool
    {
        $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        return str_contains($accept, 'application/json')
            || str_starts_with($path, '/api/')
            || strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
    }
}
