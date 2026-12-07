<?php
declare(strict_types=1);

$pdo = db();

$students = $pdo->query('SELECT * FROM mahasiswa ORDER BY id DESC')->fetchAll();
$total = (int) $pdo->query('SELECT COUNT(*) FROM mahasiswa')->fetchColumn();

$pageTitle = 'Data Mahasiswa | Teknik Komputer';
$active = 'mahasiswa';

require APP_ROOT . '/app/layout/header.php';
?>

<div class="page-head">
    <div>
        <span class="eyebrow">Program Studi Teknik Komputer</span>
        <h1>Data Mahasiswa</h1>
        <p class="subtitle">Kelola data mahasiswa yang terdaftar pada sistem.</p>
    </div>

    <a href="<?= url('/mahasiswa/tambah') ?>" class="btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" aria-hidden="true">
            <path d="M12 5v14M5 12h14"/>
        </svg>
        Tambah Mahasiswa
    </a>
</div>

<div class="stat">
    <span class="stat-label">Total Mahasiswa Terdaftar</span>
    <span class="stat-value"><?= $total ?><small>mahasiswa</small></span>
</div>

<section class="panel">

    <div class="panel-head">
        <h2>Daftar Mahasiswa</h2>
        <p>Data mahasiswa yang tersimpan dalam database.</p>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($students !== []): ?>

                    <?php foreach ($students as $row): ?>
                        <tr>
                            <td class="nim" data-label="NIM"><?= e($row['nim']) ?></td>
                            <td class="nama" data-label="Nama"><?= e($row['nama']) ?></td>
                            <td data-label="Program Studi"><span class="badge"><?= e($row['program_studi']) ?></span></td>
                            <td data-label="Aksi">
                                <div class="actions">
                                    <a href="<?= url('/mahasiswa/edit') ?>?id=<?= (int) $row['id'] ?>"
                                       class="action-link">Edit</a>

                                    <form action="<?= url('/mahasiswa/hapus') ?>" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="action-link danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty">
                            <strong>Belum ada data mahasiswa</strong>
                            Silakan tambahkan data terlebih dahulu.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</section>

<?php require APP_ROOT . '/app/layout/footer.php'; ?>
