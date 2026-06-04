<?php

$configuredUrl = rtrim((string) env('APP_URL', ''), '/');
$fallbackUrl = rtrim((string) env('BASE_URL', 'http://localhost/my-portfolio'), '/');
$appUrl = $configuredUrl !== '' ? $configuredUrl : $fallbackUrl;
$basePath = parse_url($appUrl, PHP_URL_PATH) ?: '';

return [
    'name' => env('APP_NAME', 'Yogesh Mishra Portfolio'),
    'env' => env('APP_ENV', 'production'),
    'debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOL),
    'url' => $appUrl,
    'base_url' => $appUrl,
    'base_path' => '/' . trim($basePath, '/'),
    'key' => env('APP_KEY', 'change-this-secret-key'),
    'mail' => [
        'from' => env('MAIL_FROM', 'no-reply@example.com'),
        'name' => env('MAIL_NAME', 'Yogesh Mishra Portfolio'),
    ],
    'payment' => [
        'stripe_public_key' => env('STRIPE_PUBLIC_KEY'),
        'stripe_secret_key' => env('STRIPE_SECRET_KEY'),
        'razorpay_key_id' => env('RAZORPAY_KEY_ID'),
        'razorpay_key_secret' => env('RAZORPAY_KEY_SECRET'),
    ],
];
