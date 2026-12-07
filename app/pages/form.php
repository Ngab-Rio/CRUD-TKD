<?php
declare(strict_types=1);

$pageTitle = 'Form Mahasiswa | Teknik Komputer';
$active = 'home';

require APP_ROOT . '/app/layout/header.php';
?>

<div class="form-layout narrow">

    <div class="page-head">
        <div>
            <span class="eyebrow">Latihan Client&ndash;Server</span>
            <h1>Form Input Mahasiswa</h1>
            <p class="subtitle">Data dikirim ke server melalui HTTP POST.</p>
        </div>
    </div>

    <section class="panel form-panel">

        <form action="<?= url('/proses') ?>" method="POST">

            <div class="field">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama"
                       placeholder="Nama mahasiswa" required>
            </div>

            <div class="field">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim"
                       placeholder="Contoh: 2210101001" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Kirim Data</button>
                <a href="<?= url('/') ?>" class="btn btn-ghost">Batal</a>
            </div>

        </form>

    </section>

</div>

<?php require APP_ROOT . '/app/layout/footer.php'; ?>
