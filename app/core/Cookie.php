<?php

namespace App\Core;

class Cookie
{
    public static function get(string $name, mixed $default = null): mixed
    {
        return $_COOKIE[$name] ?? $default;
    }

    public static function put(string $name, string $value, int $expiresAt, array $options = []): void
    {
        $defaults = [
            'expires' => $expiresAt,
            'path' => '/',
            'domain' => '',
            'secure' => self::isSecure(),
            'httponly' => true,
            'samesite' => (string) env('AUTH_COOKIE_SAME_SITE', 'Lax'),
        ];

        $cookieOptions = array_merge($defaults, $options);
        setcookie($name, $value, $cookieOptions);
        $_COOKIE[$name] = $value;
    }

    public static function forget(string $name, array $options = []): void
    {
        $defaults = [
            'expires' => time() - 3600,
            'path' => '/',
            'domain' => '',
            'secure' => self::isSecure(),
            'httponly' => true,
            'samesite' => (string) env('AUTH_COOKIE_SAME_SITE', 'Lax'),
        ];

        setcookie($name, '', array_merge($defaults, $options));
        unset($_COOKIE[$name]);
    }

    public static function isSecure(): bool
    {
        if (filter_var(env('AUTH_COOKIE_SECURE', null), FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) !== null) {
            return (bool) filter_var(env('AUTH_COOKIE_SECURE', false), FILTER_VALIDATE_BOOL);
        }

        $https = strtolower((string) ($_SERVER['HTTPS'] ?? ''));
        $forwardedProto = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));

        return ($https !== '' && $https !== 'off')
            || $forwardedProto === 'https'
            || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443';
    }
}
