<?php
declare(strict_types=1);

$suhu = filter_input(INPUT_POST, 'suhu', FILTER_VALIDATE_FLOAT);
$kelembapan = filter_input(INPUT_POST, 'kelembapan', FILTER_VALIDATE_FLOAT);
$lokasi = trim((string) ($_POST['lokasi'] ?? ''));

if (
    $suhu === false || $suhu === null ||
    $kelembapan === false || $kelembapan === null ||
    $kelembapan < 0 || $kelembapan > 100 ||
    $lokasi === ''
) {
    abort(422, 'Data monitoring tidak valid', 'Periksa suhu, kelembapan (0-100%), dan lokasi.');
}

$pdo = db();

$stmt = $pdo->prepare(
    'INSERT INTO monitoring (suhu, kelembapan, lokasi) VALUES (?, ?, ?)'
);
$stmt->execute([$suhu, $kelembapan, $lokasi]);

redirect('/monitoring');
