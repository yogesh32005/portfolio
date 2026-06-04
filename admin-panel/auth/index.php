<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\PortfolioRepository;
use App\Services\AdminActivityLogService;

$action = (string) ($_POST['action'] ?? $_GET['action'] ?? 'login');

if ($action === 'logout') {
    if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) {
        Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed. Please retry.']);
        header('Location: login.php', true, 302);
        exit;
    }

    $user = Auth::user();
    if ($user) {
        (new AdminActivityLogService())->log((int) $user['id'], 'auth.logout', 'Admin user signed out.', 'user', (int) $user['id']);
    }

    Auth::logout();
    Flash::set('admin_flash', ['type' => 'success', 'message' => 'Admin logged out successfully.']);
    header('Location: login.php', true, 302);
    exit;
}

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: login.php', true, 302);
    exit;
}

if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) {
    Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed. Please retry.']);
    header('Location: login.php', true, 302);
    exit;
}

$identity = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if ($identity === '' || $password === '') {
    Flash::set('admin_flash', ['type' => 'error', 'message' => 'Username/email and password are required.']);
    header('Location: login.php', true, 302);
    exit;
}

try {
    $repository = new PortfolioRepository();
    $user = $repository->findAdminByIdentity($identity);

    if (!$user || !password_verify($password, (string) $user['password_hash'])) {
        throw new RuntimeException('Admin credentials are invalid.');
    }

    Auth::login($user);
    $repository->updateLastLogin((int) $user['id']);
    (new AdminActivityLogService())->log((int) $user['id'], 'auth.login', 'Admin user signed in.', 'user', (int) $user['id']);

    header('Location: ../dashboard.php', true, 302);
    exit;
} catch (Throwable $exception) {
    Flash::set('admin_flash', ['type' => 'error', 'message' => $exception->getMessage()]);
    header('Location: login.php', true, 302);
    exit;
}
