<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Rbac;
use App\Core\Response;

class AdminAuthMiddleware
{
    public function handle(Request $request): void
    {
        (new AuthMiddleware())->handle($request);

        if (!Rbac::hasPermission((int) (Auth::id() ?? 0), 'access_admin_panel')) {
            Response::redirect(app_url());
        }
    }
}
