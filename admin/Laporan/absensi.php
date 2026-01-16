<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

// Ambil option filter
$kelasOpt = $conn->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
$siswaOpt = $conn->query("SELECT id, nis, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");

// Filter (GET)
$kelas_id = (int)($_GET['kelas_id'] ?? 0);
$siswa_id = (int)($_GET['siswa_id'] ?? 0);
$start    = $_GET['start'] ?? date('Y-m-01');
$end      = $_GET['end'] ?? date('Y-m-d');

// WHERE dinamis
$where  = "WHERE a.tanggal BETWEEN ? AND ? ";
$params = [$start, $end];
$types  = "ss";

if ($kelas_id > 0) {
  $where .= " AND s.kelas_id = ? ";
  $params[] = $kelas_id;
  $types .= "i";
}
if ($siswa_id > 0) {
  $where .= " AND a.siswa_id = ? ";
  $params[] = $siswa_id;
  $types .= "i";
}

/**
 * ✅ FIX UTAMA:
 * absensi tidak punya mapel_id
 * mapel diambil dari:
 * a.jadwal_id -> jadwal_kelas (j) -> mapel_id -> mata_pelajaran (mp)
 */
$sql = "SELECT 
          a.id,
          a.tanggal,
          a.status,
          a.keterangan,
          s.nis,
          s.nama_lengkap,
          k.nama_kelas,
          mp.nama_mapel
        FROM absensi a
        LEFT JOIN siswa s ON a.siswa_id = s.id
        LEFT JOIN kelas k ON s.kelas_id = k.id
        LEFT JOIN jadwal_kelas j ON a.jadwal_id = j.id
        LEFT JOIN mata_pelajaran mp ON j.mapel_id = mp.id
        $where
        ORDER BY a.tanggal DESC, a.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

<style>
  @media print {
    .no-print { display: none !important; }
    .content { padding: 0 !important; }
    .card { border: 0 !important; box-shadow: none !important; }
  }
</style>

<div class="app">
  <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

  <main class="content">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
      <div>
        <h3 class="mb-0">Laporan Rekap Absensi</h3>
        <div class="small text-muted">Periode: <?= e($start) ?> s/d <?= e($end) ?></div>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-dark" href="<?= e(base_url('admin/dashboard.php')) ?>">Kembali</a>
        <button class="btn btn-dark" onclick="window.print()">Print</button>
      </div>
    </div>

    <div class="card p-3 mb-3 no-print">
      <form class="row g-2" method="get">
        <div class="col-md-3">
          <label class="form-label">Dari</label>
          <input type="date" class="form-control" name="start" value="<?= e($start) ?>">
        </div>

        <div class="col-md-3">
          <label class="form-label">Sampai</label>
          <input type="date" class="form-control" name="end" value="<?= e($end) ?>">
        </div>

        <div class="col-md-3">
          <label class="form-label">Kelas</label>
          <select name="kelas_id" class="form-select">
            <option value="0">Semua</option>
            <?php while ($k = $kelasOpt->fetch_assoc()): ?>
              <option value="<?= (int)$k['id'] ?>" <?= $kelas_id === (int)$k['id'] ? 'selected' : '' ?>>
                <?= e($k['nama_kelas']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Siswa</label>
          <select name="siswa_id" class="form-select">
            <option value="0">Semua</option>
            <?php while ($s = $siswaOpt->fetch_assoc()): ?>
              <option value="<?= (int)$s['id'] ?>" <?= $siswa_id === (int)$s['id'] ? 'selected' : '' ?>>
                <?= e(($s['nis'] ?? '') . " - " . ($s['nama_lengkap'] ?? '')) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-2">
          <button class="btn btn-dark w-100 mt-4">Tampilkan</button>
        </div>
      </form>
    </div>

    <div class="card p-3">
      <div class="fw-bold mb-2">Data Absensi</div>

      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Tanggal</th>
              <th>Kelas</th>
              <th>Siswa</th>
              <th>Mapel</th>
              <th>Status</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1; while ($r = $res->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= e($r['tanggal'] ?? '-') ?></td>
                <td><?= e($r['nama_kelas'] ?? '-') ?></td>
                <td><?= e(($r['nis'] ?? '-') . ' - ' . ($r['nama_lengkap'] ?? '-')) ?></td>
                <td><?= e($r['nama_mapel'] ?? '-') ?></td>
                <td><?= e($r['status'] ?? '-') ?></td>
                <td><?= e($r['keterangan'] ?? '-') ?></td>
              </tr>
            <?php endwhile; ?>

            <?php if ($no === 1): ?>
              <tr>
                <td colspan="7" class="text-center text-muted">Tidak ada data</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="small text-muted mt-2">
        Dicetak pada: <?= e(date('Y-m-d H:i:s')) ?>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
