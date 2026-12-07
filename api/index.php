<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$public = $root . '/public';

/*
 * Saat dijalankan dengan PHP built-in server (`php -S localhost:8000 api/index.php`)
 * file statis di folder public/ tidak otomatis tersaji, jadi kita layani di sini.
 * Di Vercel, file statis ditangani oleh platform sebelum aplikasi dijalankan.
 */
if (PHP_SAPI === 'cli-server') {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $candidate = realpath($public . $requestPath);
    $publicRoot = realpath($public);

    if (
        $candidate !== false &&
        $publicRoot !== false &&
        str_starts_with($candidate, $publicRoot . DIRECTORY_SEPARATOR) &&
        is_file($candidate)
    ) {
        $mime = [
            'html'  => 'text/html; charset=UTF-8',
            'css'   => 'text/css; charset=UTF-8',
            'js'    => 'application/javascript; charset=UTF-8',
            'json'  => 'application/json; charset=UTF-8',
            'svg'   => 'image/svg+xml',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'webp'  => 'image/webp',
            'ico'   => 'image/x-icon',
        ][pathinfo($candidate, PATHINFO_EXTENSION)] ?? 'application/octet-stream';

        header('Content-Type: ' . $mime);
        readfile($candidate);
        return;
    }
}

require $root . '/app/bootstrap.php';
require $root . '/app/routes.php';
