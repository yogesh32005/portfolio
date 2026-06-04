<?php


declare(strict_types=1);

use App\Core\Config;
use App\Core\Env;
use App\Services\MaintenanceModeService;

require_once __DIR__ . '/../app/core/helpers.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $segments = explode('/', str_replace('\\', '/', $relativeClass));
    if ($segments !== []) {
        $segments[0] = strtolower($segments[0]);
    }
    $path = __DIR__ . '/../app/' . implode('/', $segments) . '.php';

    if (is_file($path)) {
        require_once $path;
    }
});


Env::load(__DIR__ . '/../.env');
Config::load(__DIR__ . '/../app/config');

$logDirectory = __DIR__ . '/../logs';
if (!is_dir($logDirectory)) {
    mkdir($logDirectory, 0775, true);
}

$debug = (bool) Config::get('app.debug', false);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', $logDirectory . '/php_errors.log');
error_reporting(E_ALL);

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

set_exception_handler(static function (Throwable $exception) use ($debug): void {
    error_log(sprintf(
        '[%s] Uncaught %s: %s in %s:%d',
        date('c'),
        $exception::class,
        $exception->getMessage(),
        $exception->getFile(),
        $exception->getLine()
    ));

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $debug ? (string) $exception : "Application error. See logs/php_errors.log.\n");
        exit(1);
    }

    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? ''));
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $wantsJson = str_contains($accept, 'application/json')
        || str_starts_with($path, '/api/')
        || str_contains($path, '/api/')
        || strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';

    http_response_code(500);
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'status' => false,
            'message' => $debug ? $exception->getMessage() : 'Unable to process the request right now.',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    header('Content-Type: text/html; charset=utf-8');
    echo $debug
        ? '<pre>' . htmlspecialchars((string) $exception, ENT_QUOTES, 'UTF-8') . '</pre>'
        : 'Something went wrong. Please try again later.';
    exit;
});

// echo "Application initialized. Debug mode is " . ($debug ? "ON" : "OFF") . ".\n";

MaintenanceModeService::enforce();

if (!defined('BASE_URL')) {
    define('BASE_URL', rtrim((string) Config::get('app.base_url', ''), '/'));
}
