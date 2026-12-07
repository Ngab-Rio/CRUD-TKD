<?php
declare(strict_types=1);

$pageTitle = 'Tambah Mahasiswa | Teknik Komputer';
$active = 'mahasiswa';

require APP_ROOT . '/app/layout/header.php';
?>

<div class="form-layout">

    <div class="page-head">
        <div>
            <span class="eyebrow">Data Mahasiswa</span>
            <h1>Tambah Mahasiswa</h1>
            <p class="subtitle">Isi data mahasiswa baru di bawah ini.</p>
        </div>
    </div>

    <section class="panel form-panel">

        <form action="<?= url('/mahasiswa/simpan') ?>" method="POST">

            <div class="field">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim"
                       placeholder="Contoh: 2210101001" required>
            </div>

            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                       placeholder="Nama mahasiswa" required>
            </div>

            <div class="field">
                <label for="prodi">Program Studi</label>
                <input type="text" id="prodi" name="prodi"
                       placeholder="Contoh: Teknik Komputer" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Data</button>
                <a href="<?= url('/mahasiswa') ?>" class="btn btn-ghost">Batal</a>
            </div>

        </form>

    </section>

    <a href="<?= url('/mahasiswa') ?>" class="back-link">&larr; Kembali ke daftar mahasiswa</a>

</div>

<?php require APP_ROOT . '/app/layout/footer.php'; ?>
