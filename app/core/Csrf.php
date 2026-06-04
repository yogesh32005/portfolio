<?php

namespace App\Core;

class Csrf
{
    private const COOKIE_NAME = 'csrf_token';

    public static function token(): string
    {
        $token = Cookie::get(self::COOKIE_NAME);
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            Cookie::put(self::COOKIE_NAME, $token, time() + 86400, [
                'httponly' => false,
                'samesite' => (string) env('CSRF_COOKIE_SAME_SITE', env('AUTH_COOKIE_SAME_SITE', 'Lax')),
            ]);
        }

        return $token;
    }

    public static function validate(?string $token): bool
    {
        $cookieToken = Cookie::get(self::COOKIE_NAME);
        return is_string($token) && is_string($cookieToken) && hash_equals($cookieToken, $token);
    }
}
