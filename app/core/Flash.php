<?php

namespace App\Core;

class Flash
{
    private const COOKIE_NAME = 'app_flash';
    private static ?array $data = null;

    public static function set(string $key, mixed $value): void
    {
        $payload = self::currentPayload();
        $payload[$key] = $value;

        Cookie::put(
            self::COOKIE_NAME,
            base64_encode(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}'),
            time() + 300
        );
        self::$data = $payload;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $payload = self::currentPayload();
        return $payload[$key] ?? $default;
    }

    private static function currentPayload(): array
    {
        if (self::$data !== null) {
            return self::$data;
        }

        $raw = Cookie::get(self::COOKIE_NAME, '');
        if (!is_string($raw) || $raw === '') {
            self::$data = [];
            return self::$data;
        }

        $decoded = json_decode(base64_decode($raw, true) ?: '{}', true);
        self::$data = is_array($decoded) ? $decoded : [];
        Cookie::forget(self::COOKIE_NAME);

        return self::$data;
    }
}
