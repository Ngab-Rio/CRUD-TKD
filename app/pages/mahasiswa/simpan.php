<?php
declare(strict_types=1);

$nim = trim((string) ($_POST['nim'] ?? ''));
$nama = trim((string) ($_POST['nama'] ?? ''));
$prodi = trim((string) ($_POST['prodi'] ?? ''));

if ($nim === '' || $nama === '' || $prodi === '') {
    abort(422, 'Data belum lengkap', 'NIM, nama, dan program studi wajib diisi.');
}

$pdo = db();

$stmt = $pdo->prepare(
    'INSERT INTO mahasiswa (nim, nama, program_studi) VALUES (?, ?, ?)'
);

try {
    $stmt->execute([$nim, $nama, $prodi]);
} catch (PDOException $exception) {
    if (is_unique_violation($exception)) {
        abort(409, 'NIM sudah terdaftar', 'Gunakan NIM lain atau edit data mahasiswa yang sudah ada.');
    }
    throw $exception;
}

redirect('/mahasiswa');
