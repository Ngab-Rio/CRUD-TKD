<?php
declare(strict_types=1);

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    abort(400, 'ID tidak valid', 'Data mahasiswa yang diminta tidak valid.');
}

$pdo = db();

$stmt = $pdo->prepare('SELECT * FROM mahasiswa WHERE id = ?');
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    abort(404, 'Data tidak ditemukan', 'Data mahasiswa yang Anda cari tidak tersedia.');
}

$pageTitle = 'Edit Mahasiswa | Teknik Komputer';
$active = 'mahasiswa';

require APP_ROOT . '/app/layout/header.php';
?>

<div class="form-layout">

    <div class="page-head">
        <div>
            <span class="eyebrow">Data Mahasiswa</span>
            <h1>Edit Mahasiswa</h1>
            <p class="subtitle">Perbarui data mahasiswa lalu simpan perubahan.</p>
        </div>
    </div>

    <section class="panel form-panel">

        <form action="<?= url('/mahasiswa/update') ?>" method="POST">

            <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">

            <div class="field">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim"
                       value="<?= e($data['nim']) ?>" required>
            </div>

            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                       value="<?= e($data['nama']) ?>" required>
            </div>

            <div class="field">
                <label for="prodi">Program Studi</label>
                <input type="text" id="prodi" name="prodi"
                       value="<?= e($data['program_studi']) ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="<?= url('/mahasiswa') ?>" class="btn btn-ghost">Batal</a>
            </div>

        </form>

    </section>

    <a href="<?= url('/mahasiswa') ?>" class="back-link">&larr; Kembali ke daftar mahasiswa</a>

</div>

<?php require APP_ROOT . '/app/layout/footer.php'; ?>
