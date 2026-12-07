<?php
declare(strict_types=1);

$pageTitle = 'Status Server | Teknik Komputer';
$active = 'info';

$tanggal = date('d-m-Y');
$waktu = date('H:i:s');

require APP_ROOT . '/app/layout/header.php';
?>

<div class="narrow">

    <div class="page-head">
        <div>
            <span class="eyebrow">Praktikum Teknologi Komunikasi Data</span>
            <h1>Server PHP Aktif</h1>
            <p class="subtitle">Waktu server saat halaman ini dimuat.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <div class="kv">
            <div class="kv-row">
                <span>Tanggal</span>
                <span><?= e($tanggal) ?></span>
            </div>
            <div class="kv-row">
                <span>Waktu</span>
                <span><?= e($waktu) ?></span>
            </div>
        </div>
    </section>

</div>

<?php require APP_ROOT . '/app/layout/footer.php'; ?>
