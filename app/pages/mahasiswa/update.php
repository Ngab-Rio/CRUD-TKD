<?php
declare(strict_types=1);

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nim = trim((string) ($_POST['nim'] ?? ''));
$nama = trim((string) ($_POST['nama'] ?? ''));
$prodi = trim((string) ($_POST['prodi'] ?? ''));

if (!$id || $nim === '' || $nama === '' || $prodi === '') {
    abort(422, 'Data tidak valid', 'Periksa kembali data yang Anda kirim.');
}

$pdo = db();

$stmt = $pdo->prepare(
    'UPDATE mahasiswa SET nim = ?, nama = ?, program_studi = ? WHERE id = ?'
);

try {
    $stmt->execute([$nim, $nama, $prodi, $id]);
} catch (PDOException $exception) {
    if (is_unique_violation($exception)) {
        abort(409, 'NIM sudah terdaftar', 'NIM tersebut dipakai oleh mahasiswa lain.');
    }
    throw $exception;
}

redirect('/mahasiswa');
