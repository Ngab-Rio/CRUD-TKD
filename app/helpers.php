<?php
declare(strict_types=1);

/**
 * Mengambil nilai environment dengan fallback.
 */
function env(string $key, ?string $default = null): ?string
{
    $value = getenv($key);

    return ($value === false || $value === '') ? $default : $value;
}

/**
 * Escape output HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * URL absolut dari root aplikasi.
 */
function url(string $path = '/'): string
{
    return '/' . ltrim($path, '/');
}

/**
 * Redirect (303 agar browser memakai GET setelah POST).
 */
function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

/**
 * Halaman error sederhana yang tetap memakai layout utama.
 */
function abort(int $status, string $title, string $message): never
{
    http_response_code($status);

    $pageTitle = $title . ' | Teknik Komputer';
    $active = '';
    $errorTitle = $title;
    $errorMessage = $message;

    require APP_ROOT . '/app/layout/header.php';
    require APP_ROOT . '/app/pages/error.php';
    require APP_ROOT . '/app/layout/footer.php';
    exit;
}
