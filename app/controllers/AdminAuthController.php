<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Rbac;
use App\Core\Request;
use App\Models\PortfolioRepository;
use App\Services\AdminActivityLogService;
use RuntimeException;
use Throwable;

class AdminAuthController extends Controller
{
    public function redirectToPanel(Request $request): void
    {
        if (Auth::check() && Rbac::hasPermission((int) (Auth::id() ?? 0), 'access_admin_panel')) {
            $this->redirect(app_url('admin-panel/dashboard'));
        }

        $this->redirect(app_url('admin-panel/login'));
    }

    public function showLogin(Request $request): void
    {
        if (Auth::check() && Rbac::hasPermission((int) (Auth::id() ?? 0), 'access_admin_panel')) {
            $this->redirect(app_url('admin-panel/dashboard'));
        }

        $this->view('admin/login', [
            'adminFlash' => Flash::get('admin_flash'),
        ], null);
    }

    public function login(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed. Please retry.']);
            $this->redirect(app_url('admin-panel/login'));
        }

        $identity = trim((string) $request->input('username'));
        $password = (string) $request->input('password');

        if ($identity === '' || $password === '') {
            Flash::set('admin_flash', ['type' => 'error', 'message' => 'Username/email and password are required.']);
            $this->redirect(app_url('admin-panel/login'));
        }

        try {
            $repository = new PortfolioRepository();
            $user = $repository->findAdminByIdentity($identity);

            if (!$user || !password_verify($password, (string) $user['password_hash'])) {
                throw new \RuntimeException('Admin credentials are invalid.');
            }

            if (!Rbac::hasPermission((int) $user['id'], 'access_admin_panel')) {
                throw new \RuntimeException('This account does not have admin panel access.');
            }

            Auth::login($user);
            $repository->updateLastLogin((int) $user['id']);
            (new AdminActivityLogService())->log(
                (int) $user['id'],
                'auth.login',
                'Admin user signed in through the MVC admin login.',
                'user',
                (int) $user['id']
            );

            $this->redirect(app_url('admin-panel/dashboard'));
        } catch (Throwable $exception) {
            Flash::set('admin_flash', ['type' => 'error', 'message' => $exception->getMessage()]);
            $this->redirect(app_url('admin-panel/login'));
        }
    }

    public function logout(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed. Please retry.']);
            $this->redirect(app_url('admin-panel/login'));
        }

        $user = Auth::user();
        if ($user) {
            (new AdminActivityLogService())->log(
                (int) $user['id'],
                'auth.logout',
                'Admin user signed out of the MVC admin panel.',
                'user',
                (int) $user['id']
            );
        }
        Auth::logout();
        Flash::set('admin_flash', ['type' => 'success', 'message' => 'Admin logged out successfully.']);
        $this->redirect(app_url('admin-panel/login'));
    }

    public function refresh(Request $request): void
    {
        try {
            $user = Auth::refresh();
        } catch (RuntimeException $exception) {
            Auth::logout();
            $this->json(false, $exception->getMessage(), null, 401);
        }

        $this->json(true, 'Access token refreshed.', [
            'user' => [
                'id' => (int) $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
                'full_name' => $user['full_name'],
            ],
            'access_expires_in' => (int) env('JWT_ACCESS_TTL', 900),
            'refresh_expires_in' => (int) env('JWT_REFRESH_TTL', 2592000),
        ]);
    }
}
