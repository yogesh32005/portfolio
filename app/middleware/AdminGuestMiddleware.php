<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Rbac;
use App\Core\Request;
use App\Core\Response;

class AdminGuestMiddleware
{
    public function handle(Request $request): void
    {
        if (Auth::check() && Rbac::hasPermission((int) (Auth::id() ?? 0), 'access_admin_panel')) {
            Response::redirect(app_url('admin-panel/dashboard'));
        }
    }
}
