<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;

class ApiAuthMiddleware
{
    public function handle(Request $request): void
    {
        if (!Auth::check()) {
            Response::json(false, 'Unauthorized.', null, 401);
        }
    }
}
