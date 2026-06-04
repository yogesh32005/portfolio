<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (admin_current_user()) {
    header('Location: dashboard.php', true, 302);
    exit;
}

header('Location: ./login.php', true, 302);
exit;
