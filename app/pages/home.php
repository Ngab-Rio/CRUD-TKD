<?php
declare(strict_types=1);

$pageTitle = 'Praktikum Teknologi Komunikasi Data | Teknik Komputer';
$active = 'home';

require APP_ROOT . '/app/layout/header.php';
?>

<div class="narrow">

    <div class="page-head">
        <div>
            <span class="eyebrow">Teknik Komputer</span>
            <h1>Praktikum Komunikasi Data</h1>
            <p class="subtitle">Pengujian aplikasi web client&ndash;server.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <h3>Identitas Praktikum</h3>

        <div class="kv">
            <div class="kv-row">
                <span>Program Studi</span>
                <span>Teknik Komputer</span>
            </div>
            <div class="kv-row">
                <span>Mata Kuliah</span>
                <span>Teknologi Komunikasi Data</span>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= url('/form') ?>" class="btn">Buka Form Mahasiswa</a>
            <a href="<?= url('/mahasiswa') ?>" class="btn btn-ghost">Data Mahasiswa</a>
            <a href="<?= url('/monitoring') ?>" class="btn btn-ghost">Monitoring</a>
        </div>
    </section>

</div>

<?php require APP_ROOT . '/app/layout/footer.php'; ?>
