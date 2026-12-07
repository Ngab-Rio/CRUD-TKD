<?php
/** @var string $pageTitle */
/** @var string $active */
$active = $active ?? '';
$pageTitle = $pageTitle ?? 'Teknik Komputer';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= url('style.css') ?>">
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a href="<?= url('/') ?>" class="brand">
            <span class="brand-mark">TK</span>
            <span>Teknik Komputer</span>
        </a>

        <nav class="nav">
            <a href="<?= url('/') ?>" class="<?= $active === 'home' ? 'active' : '' ?>">Beranda</a>
            <a href="<?= url('/mahasiswa') ?>" class="<?= $active === 'mahasiswa' ? 'active' : '' ?>">Mahasiswa</a>
            <a href="<?= url('/monitoring') ?>" class="<?= $active === 'monitoring' ? 'active' : '' ?>">Monitoring</a>
            <a href="<?= url('/info') ?>" class="<?= $active === 'info' ? 'active' : '' ?>">Info Server</a>
        </nav>
    </div>
</header>

<main class="container">
