<?php

declare(strict_types=1);

namespace Core\Support;

final class Logger
{
    public static function error(string $message, array $context = []): void
    {
        $directory = dirname(__DIR__, 2) . '/logs';
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $line = sprintf(
            "[%s] ERROR %s %s%s",
            date('Y-m-d H:i:s'),
            $message,
            $context !== [] ? json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '{}',
            PHP_EOL
        );

        file_put_contents($directory . '/app.log', $line, FILE_APPEND);
    }
}
