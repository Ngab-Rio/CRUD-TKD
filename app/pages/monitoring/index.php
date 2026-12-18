<?php
declare(strict_types=1);

$pdo = db();

$pageTitle = 'Monitoring Suhu | Teknik Komputer';
$active = 'monitoring';

// Konfigurasi pagination
$perPage = 10;
$currentPage = max(1, (int) ($_GET['page'] ?? 1));

// Hitung total data
$totalData = (int) $pdo->query(
    'SELECT COUNT(*) FROM monitoring'
)->fetchColumn();

$totalPages = max(1, (int) ceil($totalData / $perPage));
$currentPage = min($currentPage, $totalPages);

$offset = ($currentPage - 1) * $perPage;

// Data untuk tabel
$stmt = $pdo->prepare(
    'SELECT * FROM monitoring ORDER BY id DESC LIMIT :limit OFFSET :offset'
);

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$rows = $stmt->fetchAll();

// Data khusus untuk grafik (seluruh riwayat)
$chartRows = $pdo->query(
    'SELECT * FROM monitoring ORDER BY id ASC'
)->fetchAll();

$labels = [];
$suhu = [];
$kelembapan = [];

foreach ($chartRows as $row) {
    $labels[] = date('H:i:s', strtotime($row['waktu']));
    $suhu[] = (float) $row['suhu'];
    $kelembapan[] = (float) $row['kelembapan'];
}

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

        <div class="pagination">
            <span class="pagination-info">
                Halaman <?= $currentPage ?> dari <?= $totalPages ?>
            </span>
                            
            <div class="pagination-links">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?>"
                       class="pagination-btn"
                       aria-label="Halaman sebelumnya">
                        &lsaquo;
                    </a>
                <?php else: ?>
                    <span class="pagination-btn disabled">&lsaquo;</span>
                <?php endif; ?>
                
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>"
                       class="pagination-btn"
                       aria-label="Halaman selanjutnya">
                        &rsaquo;
                    </a>
                <?php else: ?>
                    <span class="pagination-btn disabled">&rsaquo;</span>
                <?php endif; ?>
            </div>
        </div>

    </section>

    <section class="panel chart-panel">
        <div class="panel-head">
            <h2>Grafik Monitoring</h2>
            <p>Visualisasi perubahan suhu dan kelembapan ruangan.</p>
        </div>
                        
        <div class="chart-wrap">
            <canvas id="grafikMonitoring"></canvas>
        </div>
    </section>
</div>


<script src="<?= url('/assets/js/chart.umd.min.js') ?>"></script>

<script>
const ctx = document.getElementById('grafikMonitoring');

const labels = <?= json_encode($labels) ?>;
const dataSuhu = <?= json_encode($suhu) ?>;
const dataKelembapan = <?= json_encode($kelembapan) ?>;

new Chart(ctx, {
    type: 'line',

    data: {
        labels: labels,

        datasets: [
            {
                label: 'Suhu (°C)',
                data: dataSuhu,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.15)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            },
            {
                label: 'Kelembapan (%)',
                data: dataKelembapan,
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.15)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }
        ]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        interaction: {
            mode: 'index',
            intersect: false
        },

        plugins: {
            legend: {
                position: 'top',
                align: 'end'
            },
            tooltip: {
                enabled: true
            }
        },

        scales: {
            x: {
                grid: {
                    display: false
                }
            },
            y: {
                beginAtZero: false,
                title: {
                    display: true,
                    text: 'Nilai Sensor'
                }
            }
        }
    }
});
</script>

<?php require APP_ROOT . '/app/layout/footer.php'; ?>
