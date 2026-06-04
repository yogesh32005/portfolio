<?php

declare(strict_types=1);

use App\Core\Router;
require_once __DIR__ . '/init.php';

$router = new Router();
require __DIR__ . '/../routes/web.php';
require __DIR__ . '/../routes/api.php';

return $router;
