<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim($path, '/');
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$routes = [
    'GET /'                    => 'home.php',
    'GET /form'                => 'form.php',
    'POST /proses'             => 'proses.php',
    'GET /info'                => 'info.php',

    'GET /mahasiswa'           => 'mahasiswa/index.php',
    'GET /mahasiswa/tambah'    => 'mahasiswa/tambah.php',
    'POST /mahasiswa/simpan'   => 'mahasiswa/simpan.php',
    'GET /mahasiswa/edit'      => 'mahasiswa/edit.php',
    'POST /mahasiswa/update'   => 'mahasiswa/update.php',
    'POST /mahasiswa/hapus'    => 'mahasiswa/hapus.php',

    'GET /monitoring'          => 'monitoring/index.php',
    'POST /monitoring/simpan'  => 'monitoring/simpan.php',
];

$key = $method . ' ' . $path;

if (isset($routes[$key])) {
    require APP_ROOT . '/app/pages/' . $routes[$key];
    return;
}

$allowed = [];
foreach (array_keys($routes) as $route) {
    [$routeMethod, $routePath] = explode(' ', $route, 2);
    if ($routePath === $path) {
        $allowed[] = $routeMethod;
    }
}

if ($allowed !== []) {
    header('Allow: ' . implode(', ', array_unique($allowed)));
    abort(405, 'Metode tidak diizinkan', 'Halaman ini tidak mendukung metode ' . $method . '.');
}

abort(404, 'Halaman tidak ditemukan', 'Alamat yang Anda buka tidak tersedia.');
