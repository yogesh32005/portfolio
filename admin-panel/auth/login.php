<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

use App\Core\Csrf;

$adminFlash = $adminFlash ?? admin_flash();

if (admin_current_user()) {
    header('Location: ../dashboard.php', true, 302);
    exit;
}
?>
<!-- admin-panel/auth/login.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Yogesh Mishra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            font-family: 'Poppins', sans-serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="glass-card rounded-3xl p-8 w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-lock text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Admin Panel</h1>
            <p class="text-gray-400 mt-2">Yogesh Mishra Portfolio</p>
        </div>

        <?php if ($adminFlash): ?>
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-xl text-sm text-red-300">
                <?= htmlspecialchars((string) $adminFlash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="<?= htmlspecialchars(app_url('admin-panel/auth/index.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST" class="space-y-6">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="login">
            <div>
                <label class="block text-gray-300 text-sm font-medium mb-2">Username or Email</label>
                <div class="relative">
                    <input 
                        type="text" 
                        name="username"
                        required
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300 pl-12"
                        placeholder="Enter username or email"
                    >
                    <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
                </div>
            </div>

            <div>
                <label class="block text-gray-300 text-sm font-medium mb-2">Password</label>
                <div class="relative">
                    <input 
                        type="password" 
                        name="password"
                        required
                        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300 pl-12"
                        placeholder="Enter password"
                    >
                    <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500"></i>
                </div>
            </div>

            <button 
                type="submit"
                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 transform hover:scale-105"
            >
                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
            </button>
        </form>

        <!-- Security Note -->
        <div class="mt-6 p-4 bg-yellow-500/10 border border-yellow-500/20 rounded-xl">
            <div class="flex items-start space-x-3">
                <i class="fas fa-shield-alt text-yellow-500 mt-1"></i>
                <div>
                    <p class="text-yellow-500 text-sm font-medium">Secure Access</p>
                    <p class="text-yellow-400/80 text-xs mt-1">Restricted to authorized personnel only.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Background Elements -->
    <div class="fixed top-10 left-10 w-72 h-72 bg-indigo-600/10 rounded-full blur-3xl"></div>
    <div class="fixed bottom-10 right-10 w-96 h-96 bg-purple-600/10 rounded-full blur-3xl"></div>

    <?php if ($adminFlash): ?>
    <script>
        window.addEventListener('load', function () {
            alert(<?= json_encode((string) $adminFlash['message']) ?>);
        });
    </script>
    <?php endif; ?>
</body>
</html>

