<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

$kelasOpt = $conn->query("SELECT id,nama_kelas FROM kelas ORDER BY nama_kelas ASC");

$kelas_id = (int)($_GET['kelas_id'] ?? 0);
$status   = $_GET['status'] ?? '';

$where = "WHERE 1=1 ";
$params = [];
$types = "";

if ($kelas_id > 0) { $where .= " AND s.kelas_id=?"; $params[]=$kelas_id; $types.="i"; }
if ($status !== '' && in_array($status,['aktif','nonaktif'])) { $where .= " AND s.status=?"; $params[]=$status; $types.="s"; }

$sql = "SELECT s.*, k.nama_kelas
        FROM siswa s
        LEFT JOIN kelas k ON s.kelas_id=k.id
        $where
        ORDER BY k.nama_kelas ASC, s.nama_lengkap ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<style>
@media print {
  .no-print { display:none !important; }
  .content { margin:0; padding:0; }
}
</style>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h3 class="mb-0">Laporan Data Siswa</h3>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="index.php">Kembali</a>
      <button class="btn btn-dark" onclick="window.print()">Print</button>
    </div>
  </div>

  <div class="card p-3 mb-3 no-print">
    <form class="row g-2" method="get">
      <div class="col-md-4">
        <label class="form-label">Kelas</label>
        <select name="kelas_id" class="form-select">
          <option value="0">Semua</option>
          <?php while($k=$kelasOpt->fetch_assoc()): ?>
            <option value="<?= (int)$k['id'] ?>" <?= $kelas_id==(int)$k['id']?'selected':'' ?>>
              <?= e($k['nama_kelas']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="">Semua</option>
          <option value="aktif" <?= $status==='aktif'?'selected':'' ?>>aktif</option>
          <option value="nonaktif" <?= $status==='nonaktif'?'selected':'' ?>>nonaktif</option>
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-dark w-100">Tampilkan</button>
      </div>
    </form>
  </div>

  <div class="card p-3">
    <div class="fw-bold mb-2">Daftar Siswa</div>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>#</th><th>NISN</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>JK</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php $no=1; while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= e($r['nisn'] ?? '-') ?></td>
            <td><?= e($r['nis'] ?? '-') ?></td>
            <td><?= e($r['nama_lengkap']) ?></td>
            <td><?= e($r['nama_kelas'] ?? '-') ?></td>
            <td><?= e($r['jenis_kelamin'] ?? '-') ?></td>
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
