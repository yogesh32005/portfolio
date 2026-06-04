<?php

namespace App\Middleware;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;

class AdminCsrfMiddleware
{
    public function handle(Request $request): void
    {
        if ($request->method() !== 'POST') {
            return;
        }

        if (Csrf::validate((string) $request->input('_token'))) {
            return;
        }

        Response::json(false, 'Security validation failed. Please retry.', null, 422);
    }
}
