<?php
declare(strict_types=1);

$pdo = db();
$rows = $pdo->query('SELECT * FROM monitoring ORDER BY id DESC')->fetchAll();

$pageTitle = 'Monitoring Suhu | Teknik Komputer';
$active = 'monitoring';

require APP_ROOT . '/app/layout/header.php';
?>

<div class="page-head">
    <div>
        <span class="eyebrow">Sensor Lingkungan</span>
        <h1>Monitoring Suhu</h1>
        <p class="subtitle">Catat dan pantau suhu serta kelembapan ruangan.</p>
    </div>
</div>

<div class="split">

    <section class="panel">
        <div class="panel-head">
            <h3>Input Data Sensor</h3>
            <p>Masukkan hasil pembacaan sensor.</p>
        </div>

        <form action="<?= url('/monitoring/simpan') ?>" method="POST" class="form-panel">

            <div class="field">
                <label for="suhu">Suhu (&deg;C)</label>
                <input type="number" id="suhu" name="suhu"
                       step="0.01" placeholder="Contoh: 27.50" required>
            </div>

            <div class="field">
                <label for="kelembapan">Kelembapan (%)</label>
                <input type="number" id="kelembapan" name="kelembapan"
                       step="0.01" min="0" max="100"
                       placeholder="Contoh: 65.00" required>
            </div>

            <div class="field">
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi"
                       placeholder="Contoh: Lab Jaringan" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Kirim Data</button>
            </div>

        </form>
    </section>

    <section class="panel">

        <div class="panel-head">
            <h2>Data Monitoring</h2>
            <p>Riwayat pembacaan sensor terbaru.</p>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Suhu</th>
                        <th>Kelembapan</th>
                        <th>Lokasi</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($rows !== []): ?>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td class="nim" data-label="ID">#<?= (int) $row['id'] ?></td>
                                <td data-label="Suhu"><?= e(number_format((float) $row['suhu'], 2)) ?> &deg;C</td>
                                <td data-label="Kelembapan"><?= e(number_format((float) $row['kelembapan'], 2)) ?> %</td>
                                <td data-label="Lokasi"><span class="badge"><?= e($row['lokasi']) ?></span></td>
                                <td class="nim" data-label="Waktu"><?= e(date('d-m-Y H:i:s', strtotime((string) $row['waktu']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty">
                                <strong>Belum ada data monitoring</strong>
                                Silakan kirim pembacaan sensor pertama.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

</div>

<?php require APP_ROOT . '/app/layout/footer.php'; ?>
