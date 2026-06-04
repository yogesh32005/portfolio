<?php

declare(strict_types=1);

if (is_file(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    foreach ($lines as $line) {
        if (!str_contains($line, '=') || str_starts_with(trim($line), '#')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value, " \t\n\r\0\x0B\"'"));
    }
}

$migrationFiles = glob(__DIR__ . '/migrations/*.sql') ?: [];
sort($migrationFiles, SORT_NATURAL);
$fresh = in_array('--fresh', $argv ?? [], true);

if ($migrationFiles === []) {
    exit("No migration files found.\n");
}

$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_NAME') ?: 'portfolio_db';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';

$pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

foreach ($migrationFiles as $migrationFile) {
    $sql = file_get_contents($migrationFile);
    if ($sql === false) {
        exit("Unable to read migration file: {$migrationFile}\n");
    }

    $isDestructive = preg_match('/\bDROP\s+TABLE\b/i', $sql) === 1
        || preg_match('/\bTRUNCATE\s+TABLE\b/i', $sql) === 1;

    if ($isDestructive && !$fresh) {
        echo 'Skipping destructive migration without --fresh: ' . basename($migrationFile) . "\n";
        continue;
    }

    $pdo->exec($sql);
}

echo "Migration completed for {$database}. Use --fresh only when you intentionally want destructive schema rebuilds.\n";
