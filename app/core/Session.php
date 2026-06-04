<?php

namespace App\Core;

class Session
{
    public static function start(): void
    {
        // Sessions are intentionally disabled. Authentication and flash state use cookies instead.
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return Flash::get($key, $default);
    }

    public static function put(string $key, mixed $value): void
    {
        Flash::set($key, $value);
    }

    public static function forget(string $key): void
    {
        Cookie::forget($key);
    }

    public static function flash(string $key, mixed $value): void
    {
        Flash::set($key, $value);
    }

    public static function getFlash(string $key, mixed $default = null): mixed
    {
        return Flash::get($key, $default);
    }

    public static function invalidate(): void
    {
        Cookie::forget((string) env('JWT_ACCESS_COOKIE', 'access_token'));
        Cookie::forget((string) env('JWT_REFRESH_COOKIE', 'refresh_token'));
    }
}
