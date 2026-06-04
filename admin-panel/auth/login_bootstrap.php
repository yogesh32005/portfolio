<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

$adminFlash = admin_flash();
if (admin_current_user()) {
    header('Location: ../dashboard.php', true, 302);
    exit;
}

require __DIR__ . '/login.php';
