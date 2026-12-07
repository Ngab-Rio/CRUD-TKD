<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

/**
 * Memuat file .env sederhana untuk pengembangan lokal.
 * Di Vercel konfigurasi dibaca dari Environment Variables.
 */
function load_env(string $file): void
{
    if (!is_file($file)) {
        return;
    }

    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
        $key = trim($key);
        if ($key === '' || getenv($key) !== false) {
            continue;
        }

        $value = trim($value);
        if (
            strlen($value) >= 2 &&
            (($value[0] === '"' && str_ends_with($value, '"')) ||
                ($value[0] === "'" && str_ends_with($value, "'")))
        ) {
            $value = substr($value, 1, -1);
        }

        putenv($key . '=' . $value);
        $_ENV[$key] = $value;
    }
}

load_env(APP_ROOT . '/.env');

define('APP_DEBUG', filter_var(getenv('APP_DEBUG') ?: '0', FILTER_VALIDATE_BOOL));

require APP_ROOT . '/app/helpers.php';
require APP_ROOT . '/app/database.php';

date_default_timezone_set((string) env('APP_TIMEZONE', 'Asia/Jakarta'));
