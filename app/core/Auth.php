<?php

namespace App\Core;

use App\Models\RefreshToken;
use App\Models\User;
use RuntimeException;

class Auth
{
    private static ?array $user = null;
    private static ?array $claims = null;
    private static bool $resolved = false;

    public static function user(): ?array
    {
        self::resolve();
        return self::$user;
    }

    public static function login(array $user): void
    {
        self::issueTokens($user);
        self::$user = (new User())->find((int) $user['id']);
        self::$claims = [
            'sub' => (int) $user['id'],
            'role' => $user['role'] ?? null,
        ];
        self::$resolved = true;
    }

    public static function logout(): void
    {
        $refreshCookie = Cookie::get((string) env('JWT_REFRESH_COOKIE', 'refresh_token'));
        if (is_string($refreshCookie) && $refreshCookie !== '') {
            try {
                $claims = self::decodeToken($refreshCookie, false);
                if (($claims['type'] ?? null) === 'refresh' && isset($claims['jti'])) {
                    (new RefreshToken())->revokeByJti((string) $claims['jti']);
                }
            } catch (RuntimeException) {
            }
        }

        Cookie::forget((string) env('JWT_ACCESS_COOKIE', 'access_token'));
        Cookie::forget((string) env('JWT_REFRESH_COOKIE', 'refresh_token'));
        self::$user = null;
        self::$claims = null;
        self::$resolved = true;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function role(): ?string
    {
        self::resolve();
        return self::$claims['role'] ?? null;
    }

    public static function claims(): ?array
    {
        self::resolve();
        return self::$claims;
    }

    public static function refresh(): array
    {
        $refreshCookie = Cookie::get((string) env('JWT_REFRESH_COOKIE', 'refresh_token'));
        if (!is_string($refreshCookie) || $refreshCookie === '') {
            throw new RuntimeException('Refresh token missing.');
        }

        $claims = self::decodeToken($refreshCookie);
        if (($claims['type'] ?? null) !== 'refresh') {
            throw new RuntimeException('Invalid refresh token.');
        }

        $refreshToken = (new RefreshToken())->findActiveByJti((string) ($claims['jti'] ?? ''));
        if (!$refreshToken || (int) $refreshToken['user_id'] !== (int) ($claims['sub'] ?? 0)) {
            throw new RuntimeException('Refresh token revoked.');
        }

        if (!password_verify($refreshCookie, (string) $refreshToken['token_hash'])) {
            (new RefreshToken())->revokeByJti((string) $refreshToken['jti']);
            throw new RuntimeException('Refresh token mismatch.');
        }

        $user = (new User())->find((int) $refreshToken['user_id']);
        if (!$user || empty($user['is_active'])) {
            (new RefreshToken())->revokeByJti((string) $refreshToken['jti']);
            throw new RuntimeException('User unavailable.');
        }

        (new RefreshToken())->touch((int) $refreshToken['id']);
        (new RefreshToken())->revokeByJti((string) $refreshToken['jti']);
        self::issueTokens($user);

        self::$user = $user;
        self::$claims = [
            'sub' => (int) $user['id'],
            'role' => $user['role'],
        ];
        self::$resolved = true;

        return $user;
    }

    private static function resolve(): void
    {
        if (self::$resolved) {
            return;
        }

        self::$resolved = true;
        $accessCookie = Cookie::get((string) env('JWT_ACCESS_COOKIE', 'access_token'));
        if (!is_string($accessCookie) || $accessCookie === '') {
            return;
        }

        try {
            $claims = self::decodeToken($accessCookie);
        } catch (RuntimeException) {
            return;
        }

        if (($claims['type'] ?? null) !== 'access') {
            return;
        }

        $user = (new User())->find((int) ($claims['sub'] ?? 0));
        if (!$user || empty($user['is_active'])) {
            return;
        }

        self::$claims = $claims;
        self::$user = $user;
    }

    private static function issueTokens(array $user): void
    {
        $now = time();
        $accessTtl = (int) env('JWT_ACCESS_TTL', 900);
        $refreshTtl = (int) env('JWT_REFRESH_TTL', 2592000);
        $issuer = (string) env('JWT_ISSUER', parse_url((string) config('app.url', 'my-portfolio'), PHP_URL_HOST) ?: 'my-portfolio');
        $accessJti = bin2hex(random_bytes(16));
        $refreshJti = bin2hex(random_bytes(16));

        $accessToken = Jwt::encode([
            'iss' => $issuer,
            'sub' => (int) $user['id'],
            'role' => $user['role'],
            'type' => 'access',
            'jti' => $accessJti,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $accessTtl,
        ], self::secret());

        $refreshToken = Jwt::encode([
            'iss' => $issuer,
            'sub' => (int) $user['id'],
            'role' => $user['role'],
            'type' => 'refresh',
            'jti' => $refreshJti,
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + $refreshTtl,
        ], self::secret());

        (new RefreshToken())->create(
            (int) $user['id'],
            $refreshJti,
            $refreshToken,
            $now + $refreshTtl,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        );

        Cookie::put((string) env('JWT_ACCESS_COOKIE', 'access_token'), $accessToken, $now + $accessTtl);
        Cookie::put((string) env('JWT_REFRESH_COOKIE', 'refresh_token'), $refreshToken, $now + $refreshTtl);
    }

    private static function decodeToken(string $token, bool $validateExpiration = true): array
    {
        $claims = Jwt::decode($token, self::secret(), $validateExpiration);
        $issuer = (string) env('JWT_ISSUER', parse_url((string) config('app.url', 'my-portfolio'), PHP_URL_HOST) ?: 'my-portfolio');
        if (($claims['iss'] ?? null) !== $issuer) {
            throw new RuntimeException('Invalid issuer.');
        }

        return $claims;
    }

    private static function secret(): string
    {
        $secret = (string) env('JWT_SECRET', config('app.key'));
        if ($secret === '' || $secret === 'change-this-secret-key') {
            throw new RuntimeException('JWT secret is not configured.');
        }

        return $secret;
    }
}
