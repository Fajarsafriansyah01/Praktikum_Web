<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

$kelasOpt = $conn->query("SELECT id,nama_kelas FROM kelas ORDER BY nama_kelas ASC");

$kelas_id = (int)($_GET['kelas_id'] ?? 0);
$hari = $_GET['hari'] ?? '';

$where="WHERE 1=1 ";
$params=[]; $types="";

if($kelas_id>0){ $where.=" AND j.kelas_id=?"; $params[]=$kelas_id; $types.="i"; }
if($hari!=='' && in_array($hari,['senin','selasa','rabu','kamis','jumat','sabtu'])){
  $where.=" AND j.hari=?"; $params[]=$hari; $types.="s";
}

$sql="SELECT j.*, k.nama_kelas, m.nama_mapel, u.nama_lengkap AS guru_nama
      FROM jadwal_kelas j
      LEFT JOIN kelas k ON j.kelas_id=k.id
      LEFT JOIN mata_pelajaran m ON j.mapel_id=m.id
      LEFT JOIN users u ON j.guru_id=u.id
      $where
      ORDER BY k.nama_kelas ASC,
               FIELD(j.hari,'senin','selasa','rabu','kamis','jumat','sabtu'),
               j.id ASC";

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
    <h3 class="mb-0">Laporan Jadwal Kelas</h3>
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
        <label class="form-label">Hari</label>
        <select name="hari" class="form-select">
          <option value="">Semua</option>
          <?php foreach(['senin','selasa','rabu','kamis','jumat','sabtu'] as $h): ?>
            <option value="<?= $h ?>" <?= $hari===$h?'selected':'' ?>><?= ucfirst($h) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-dark w-100">Tampilkan</button>
      </div>
    </form>
  </div>

  <div class="card p-3">
    <div class="fw-bold mb-2">Jadwal</div>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>#</th><th>Hari</th><th>Sesi</th><th>Kelas</th><th>Mapel</th><th>Guru</th><th>Ruangan</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php
          $no=1;
          $sesiCounter = []; // hitung sesi per (kelas+hari)
          while($r=$res->fetch_assoc()):
            $key = ($r['kelas_id'] ?? '0') . '|' . ($r['hari'] ?? '');
            $sesiCounter[$key] = ($sesiCounter[$key] ?? 0) + 1;
            $sesi = $sesiCounter[$key];
        ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= e($r['hari'] ?? '-') ?></td>
            <td><?= (int)$sesi ?></td>
            <td><?= e($r['nama_kelas'] ?? '-') ?></td>
            <td><?= e($r['nama_mapel'] ?? '-') ?></td>
            <td><?= e($r['guru_nama'] ?? '-') ?></td>
            <td><?= e($r['ruangan'] ?? '-') ?></td>
            <td><?= e($r['status'] ?? '-') ?></td>
          </tr>
        <?php endwhile; ?>
        <?php if($no===1): ?>
          <tr><td colspan="8" class="text-center text-muted">Tidak ada data</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
