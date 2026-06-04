<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Rbac;
use App\Core\Response;

class PermissionMiddleware
{
    public function handle(Request $request): void
    {
        if (!Rbac::hasPermission((int) (Auth::id() ?? 0), $this->permission())) {
            Response::json(false, 'Forbidden.', null, 403);
        }
    }

    protected function permission(): string
    {
        return 'manage_products';
    }
}
