<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

$guruOpt = $conn->query("SELECT id,nama_lengkap FROM users WHERE role='guru' ORDER BY nama_lengkap ASC");
$kelasOpt = $conn->query("SELECT id,nama_kelas FROM kelas ORDER BY nama_kelas ASC");

$guru_id = (int)($_GET['guru_id'] ?? 0);
$kelas_id = (int)($_GET['kelas_id'] ?? 0);

$where="WHERE 1=1 ";
$params=[]; $types="";

if($guru_id>0){ $where.=" AND m.guru_id=?"; $params[]=$guru_id; $types.="i"; }
if($kelas_id>0){ $where.=" AND m.kelas_id=?"; $params[]=$kelas_id; $types.="i"; }

$sql="SELECT m.*, k.nama_kelas, u.nama_lengkap AS guru_nama
      FROM mata_pelajaran m
      LEFT JOIN kelas k ON m.kelas_id=k.id
      LEFT JOIN users u ON m.guru_id=u.id
      $where
      ORDER BY u.nama_lengkap ASC, k.nama_kelas ASC, m.nama_mapel ASC";

$stmt=$conn->prepare($sql);
if(!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$res=$stmt->get_result();
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<style>@media print{ .no-print{display:none !important;} }</style>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h3 class="mb-0">Laporan Guru & Mata Pelajaran</h3>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="index.php">Kembali</a>
      <button class="btn btn-dark" onclick="window.print()">Print</button>
    </div>
  </div>

  <div class="card p-3 mb-3 no-print">
    <form class="row g-2" method="get">
      <div class="col-md-4">
        <label class="form-label">Guru</label>
        <select name="guru_id" class="form-select">
          <option value="0">Semua</option>
          <?php while($g=$guruOpt->fetch_assoc()): ?>
            <option value="<?= (int)$g['id'] ?>" <?= $guru_id==(int)$g['id']?'selected':'' ?>><?= e($g['nama_lengkap']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Kelas</label>
        <select name="kelas_id" class="form-select">
          <option value="0">Semua</option>
          <?php while($k=$kelasOpt->fetch_assoc()): ?>
            <option value="<?= (int)$k['id'] ?>" <?= $kelas_id==(int)$k['id']?'selected':'' ?>><?= e($k['nama_kelas']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-dark w-100">Tampilkan</button>
      </div>
    </form>
  </div>

  <div class="card p-3">
    <div class="fw-bold mb-2">Daftar Mapel & Beban</div>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead><tr><th>#</th><th>Guru</th><th>Kelas</th><th>Kode</th><th>Mapel</th><th>Jam/Minggu</th><th>Status</th></tr></thead>
        <tbody>
        <?php $no=1; while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= e($r['guru_nama'] ?? '-') ?></td>
            <td><?= e($r['nama_kelas'] ?? '-') ?></td>
            <td><?= e($r['kode_mapel'] ?? '-') ?></td>
            <td><?= e($r['nama_mapel'] ?? '-') ?></td>
            <td><?= e($r['jam_per_minggu'] ?? 0) ?></td>
            <td><?= e($r['status'] ?? '-') ?></td>
          </tr>
        <?php endwhile; ?>
        <?php if($no===1): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada data</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
