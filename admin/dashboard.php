<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_role('admin');

$cntSiswa = (int)($conn->query("SELECT COUNT(*) c FROM siswa")->fetch_assoc()['c'] ?? 0);
$cntKelas = (int)($conn->query("SELECT COUNT(*) c FROM kelas")->fetch_assoc()['c'] ?? 0);
$cntGuru  = (int)($conn->query("SELECT COUNT(*) c FROM users WHERE role='guru'")->fetch_assoc()['c'] ?? 0);

/**
 * Statistik 1: jumlah siswa per kelas
 */
$kelasLabels = [];
$kelasCounts = [];
$q1 = $conn->query("
  SELECT k.nama_kelas, COUNT(s.id) AS total
  FROM kelas k
  LEFT JOIN siswa s ON s.kelas_id = k.id
  GROUP BY k.id
  ORDER BY k.nama_kelas ASC
");
while ($r = $q1->fetch_assoc()) {
  $kelasLabels[] = $r['nama_kelas'];
  $kelasCounts[] = (int)$r['total'];
}

/**
 * Statistik 2: Top 10 siswa berdasarkan total poin (prestasi & pelanggaran)
 * memakai kolom di tabel siswa: total_poin_prestasi & total_poin_pelanggaran
 */
$topLabels = [];
$topPrestasi = [];
$topPelanggaran = [];
$q2 = $conn->query("
  SELECT nis, nama_lengkap, total_poin_prestasi, total_poin_pelanggaran
  FROM siswa
  ORDER BY (total_poin_prestasi + total_poin_pelanggaran) DESC
  LIMIT 10
");
while ($r = $q2->fetch_assoc()) {
  $topLabels[] = $r['nis'].' - '.$r['nama_lengkap'];
  $topPrestasi[] = (int)$r['total_poin_prestasi'];
  $topPelanggaran[] = (int)$r['total_poin_pelanggaran'];
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="app">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Dashboard Admin</h3>
    </div>

    <?php flash(); ?>

    <div class="row g-3">
      <div class="col-md-4">
        <div class="card p-3">
          <div class="text-muted">Total Siswa</div>
          <div class="fs-2 fw-bold"><?= e($cntSiswa) ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3">
          <div class="text-muted">Total Kelas</div>
          <div class="fs-2 fw-bold"><?= e($cntKelas) ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3">
          <div class="text-muted">Total Guru</div>
          <div class="fs-2 fw-bold"><?= e($cntGuru) ?></div>
        </div>
      </div>
    </div>

    <!-- Statistik: siswa per kelas -->
    <div class="card p-3 mt-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-bold">Statistik Siswa per Kelas</div>
          <div class="small text-muted">Jumlah siswa pada setiap kelas</div>
        </div>
      </div>
      <div class="mt-2">
        <canvas id="chartKelas" height="110"></canvas>
      </div>
    </div>

    <!-- Statistik: Top 10 poin -->
    <div class="card p-3 mt-3">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-bold">Top 10 Poin Siswa</div>
          <div class="small text-muted">Perbandingan poin prestasi & pelanggaran</div>
        </div>
      </div>
      <div class="mt-2">
        <canvas id="chartPoin" height="140"></canvas>
      </div>
    </div>

    <!-- Chart.js (PASTI ADA) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
      // Chart 1: Siswa per kelas
      const kelasLabels = <?= json_encode($kelasLabels) ?>;
      const kelasCounts = <?= json_encode($kelasCounts) ?>;

      new Chart(document.getElementById('chartKelas'), {
        type: 'bar',
        data: {
          labels: kelasLabels,
          datasets: [{
            label: 'Jumlah Siswa',
            data: kelasCounts
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: true } },
          scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } }
          }
        }
      });

      // Chart 2: Top 10 poin
      const topLabels = <?= json_encode($topLabels) ?>;
      const topPrestasi = <?= json_encode($topPrestasi) ?>;
      const topPelanggaran = <?= json_encode($topPelanggaran) ?>;

      new Chart(document.getElementById('chartPoin'), {
        type: 'bar',
        data: {
          labels: topLabels,
          datasets: [
            { label: 'Poin Prestasi', data: topPrestasi },
            { label: 'Poin Pelanggaran', data: topPelanggaran }
          ]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: true } },
          scales: {
            x: { ticks: { autoSkip: false, maxRotation: 60, minRotation: 30 } },
            y: { beginAtZero: true, ticks: { precision: 0 } }
          }
        }
      });
    </script>
  </main>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
