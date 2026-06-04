<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;

class AuthMiddleware
{
    public function handle(Request $request): void
    {
        if (Auth::check()) {
            return;
        }

        if ($request->isApi()) {
            Response::json(false, 'Unauthorized.', null, 401);
        }

        Response::redirect(app_url('admin-panel/login'));
    }
}
