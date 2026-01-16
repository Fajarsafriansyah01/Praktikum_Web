<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

$siswaOpt = $conn->query("SELECT id, nis, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");

$siswa_id = (int)($_GET['siswa_id'] ?? 0);
$start = $_GET['start'] ?? date('Y-m-01');
$end   = $_GET['end'] ?? date('Y-m-d');

$wherePrest="WHERE p.tanggal BETWEEN ? AND ? ";
$wherePel="WHERE p.tanggal BETWEEN ? AND ? ";
$params=[$start,$end]; $types="ss";

if($siswa_id>0){
  $wherePrest.=" AND p.siswa_id=?"; 
  $wherePel.=" AND p.siswa_id=?";
  $params[]=$siswa_id; 
  $types.="i";
}

$sqlPrest="SELECT p.*, s.nis, s.nama_lengkap
          FROM poin_prestasi p
          LEFT JOIN siswa s ON p.siswa_id=s.id
          $wherePrest
          ORDER BY p.tanggal DESC, p.id DESC";

$sqlPel="SELECT p.*, s.nis, s.nama_lengkap
         FROM poin_pelanggaran p
         LEFT JOIN siswa s ON p.siswa_id=s.id
         $wherePel
         ORDER BY p.tanggal DESC, p.id DESC";

$stmt1=$conn->prepare($sqlPrest);
$stmt1->bind_param($types, ...$params);
$stmt1->execute();
$prestasi=$stmt1->get_result();

$stmt2=$conn->prepare($sqlPel);
$stmt2->bind_param($types, ...$params);
$stmt2->execute();
$pelanggaran=$stmt2->get_result();
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<style>@media print{ .no-print{display:none !important;} }</style>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h3 class="mb-0">Laporan Poin</h3>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="index.php">Kembali</a>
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
      <div class="col-md-4">
        <label class="form-label">Siswa</label>
        <select name="siswa_id" class="form-select">
          <option value="0">Semua</option>
          <?php while($s=$siswaOpt->fetch_assoc()): ?>
            <option value="<?= (int)$s['id'] ?>" <?= $siswa_id==(int)$s['id']?'selected':'' ?>>
              <?= e(($s['nis']??'')." - ".$s['nama_lengkap']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-dark w-100">Tampilkan</button>
      </div>
    </form>
  </div>

  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card p-3">
        <div class="fw-bold mb-2">Prestasi</div>
        <div class="table-responsive">
          <table class="table table-striped table-sm align-middle">
            <thead><tr><th>#</th><th>Tgl</th><th>Siswa</th><th>Prestasi/Kategori</th><th>Poin</th></tr></thead>
            <tbody>
            <?php $no=1; while($r=$prestasi->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= e($r['tanggal'] ?? '-') ?></td>
                <td><?= e(($r['nis']??'').' - '.($r['nama_lengkap']??'-')) ?></td>
                <td><?= e($r['nama_prestasi'] ?? ($r['kategori'] ?? '-')) ?></td>
                <td><?= e($r['poin'] ?? 0) ?></td>
              </tr>
            <?php endwhile; ?>
            <?php if($no===1): ?><tr><td colspan="5" class="text-center text-muted">Belum ada</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card p-3">
        <div class="fw-bold mb-2">Pelanggaran</div>
        <div class="table-responsive">
          <table class="table table-striped table-sm align-middle">
            <thead><tr><th>#</th><th>Tgl</th><th>Siswa</th><th>Pelanggaran/Kategori</th><th>Poin</th></tr></thead>
            <tbody>
            <?php $no=1; while($r=$pelanggaran->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= e($r['tanggal'] ?? '-') ?></td>
                <td><?= e(($r['nis']??'').' - '.($r['nama_lengkap']??'-')) ?></td>
                <td><?= e($r['jenis_pelanggaran'] ?? ($r['kategori'] ?? '-')) ?></td>
                <td><?= e($r['poin'] ?? 0) ?></td>
              </tr>
            <?php endwhile; ?>
            <?php if($no===1): ?><tr><td colspan="5" class="text-center text-muted">Belum ada</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
