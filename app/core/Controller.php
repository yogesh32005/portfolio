<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = 'layouts/app'): void
    {
        View::render($view, $data, $layout);
    }

    protected function json(bool $status, string $message, mixed $data = null, int $code = 200): void
    {
        Response::json($status, $message, $data, $code);
    }

    protected function redirect(string $path): void
    {
        Response::redirect($path);
    }
}
