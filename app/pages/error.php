<?php
/** @var string $errorTitle */
/** @var string $errorMessage */
?>
<div class="narrow">

    <div class="page-head">
        <div>
            <span class="eyebrow">Terjadi Kesalahan</span>
            <h1><?= e($errorTitle ?? 'Terjadi kesalahan') ?></h1>
            <p class="subtitle"><?= e($errorMessage ?? 'Silakan coba lagi.') ?></p>
        </div>
    </div>

    <section class="panel form-panel">
        <div class="form-actions">
            <a href="<?= url('/') ?>" class="btn">Kembali ke Beranda</a>
            <a href="<?= url('/mahasiswa') ?>" class="btn btn-ghost">Data Mahasiswa</a>
        </div>
    </section>

</div>
