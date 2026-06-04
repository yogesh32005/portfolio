<?php

namespace App\Controllers\Api;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Validator;
use App\Models\User;
use RuntimeException;


class AuthApiController extends Controller
{
    public function login(Request $request): void
    {
        $payload = $request->only(['email', 'password']);
        $errors = Validator::validate($payload, [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8'],
        ]);

        if ($errors !== []) {
            $this->json(false, 'Validation failed.', ['errors' => $errors], 422);
        }

        $user = (new User())->findByEmail($payload['email']);
        if (!$user || empty($user['is_active']) || !password_verify($payload['password'], $user['password_hash'])) {
            $this->json(false, 'Invalid credentials.', null, 401);
        }

        Auth::login($user);

        $this->json(true, 'Login successful.', [
            'user' => [
                'id' => (int) $user['id'],
                'name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ],
            'access_expires_in' => (int) env('JWT_ACCESS_TTL', 900),
            'refresh_expires_in' => (int) env('JWT_REFRESH_TTL', 2592000),
        ]);
    }

    public function register(Request $request): void
    {
        if (!filter_var(env('ALLOW_PUBLIC_REGISTRATION', false), FILTER_VALIDATE_BOOL)) {
            $this->json(false, 'Public registration is disabled.', null, 403);
        }

        $payload = $request->only(['name', 'email', 'password']);
        $errors = Validator::validate($payload, [
            'name' => ['required', 'min:2'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8'],
        ]);

        $userModel = new User();
        if ($userModel->findByEmail($payload['email'] ?? '')) {
            $errors['email'][] = 'Email is already in use.';
        }

        if ($errors !== []) {
            $this->json(false, 'Validation failed.', ['errors' => $errors], 422);
        }

        $userId = $userModel->create([
            'username' => strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '.', trim($payload['name'])) ?: 'user')),
            'email' => trim($payload['email']),
            'password' => $payload['password'],
            'full_name' => trim($payload['name']),
            'role' => 'moderator',
        ]);

        $user = $userModel->find($userId);
        Auth::login($userModel->findByEmail(trim($payload['email'])) ?? $user);
        $this->json(true, 'Registration successful.', [
            'user' => $user,
            'access_expires_in' => (int) env('JWT_ACCESS_TTL', 900),
            'refresh_expires_in' => (int) env('JWT_REFRESH_TTL', 2592000),
        ], 201);
    }

    public function refresh(Request $request): void
    {
        try {
            $user = Auth::refresh();
        } catch (RuntimeException $exception) {
            Auth::logout();
            $this->json(false, $exception->getMessage(), null, 401);
        }

        $this->json(true, 'Access token refreshed.', [
            'user' => $user,
            'access_expires_in' => (int) env('JWT_ACCESS_TTL', 900),
            'refresh_expires_in' => (int) env('JWT_REFRESH_TTL', 2592000),
        ]);
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        $this->json(true, 'Logout successful.');
    }
}
