<?php
declare(strict_types=1);

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    abort(400, 'ID tidak valid', 'Data mahasiswa yang ingin dihapus tidak valid.');
}

$pdo = db();

$stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE id = ?');
$stmt->execute([$id]);

if ($stmt->rowCount() === 0) {
    abort(404, 'Data tidak ditemukan', 'Data mahasiswa sudah tidak ada.');
}

redirect('/mahasiswa');
