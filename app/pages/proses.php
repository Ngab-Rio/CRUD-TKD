<?php
declare(strict_types=1);

$nama = trim((string) ($_POST['nama'] ?? ''));
$nim = trim((string) ($_POST['nim'] ?? ''));

if ($nama === '' || $nim === '') {
    abort(422, 'Data tidak lengkap', 'Nama dan NIM wajib diisi sebelum dikirim.');
}

$pageTitle = 'Data Diterima | Teknik Komputer';
$active = 'home';

require APP_ROOT . '/app/layout/header.php';
?>

<div class="narrow">

    <div class="page-head">
        <div>
            <span class="eyebrow">Respons Server</span>
            <h1>Data Diterima</h1>
            <p class="subtitle">Data berhasil diterima melalui HTTP POST.</p>
        </div>
    </div>

    <section class="panel form-panel prose">

        <div class="kv">
            <div class="kv-row">
                <span>Nama</span>
                <span><?= e($nama) ?></span>
            </div>
            <div class="kv-row">
                <span>NIM</span>
                <span><?= e($nim) ?></span>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= url('/form') ?>" class="btn btn-ghost">&larr; Kembali ke Form</a>
        </div>

    </section>

</div>

<?php require APP_ROOT . '/app/layout/footer.php'; ?>
