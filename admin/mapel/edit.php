<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$id=(int)($_GET['id'] ?? 0);
$stmt=$conn->prepare("SELECT * FROM mata_pelajaran WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r=$stmt->get_result()->fetch_assoc();
if(!$r){ set_flash('danger','Data tidak ditemukan.'); header("Location: index.php"); exit; }

$kelas=$conn->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
$guru=$conn->query("SELECT id, nama_lengkap FROM users WHERE role='guru' ORDER BY nama_lengkap ASC");

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $kode=trim($_POST['kode_mapel'] ?? '');
  $nama=trim($_POST['nama_mapel'] ?? '');
  $kelas_id=(int)($_POST['kelas_id'] ?? 0);
  $guru_id=$_POST['guru_id']!=='' ? (int)$_POST['guru_id'] : null;
  $kategori=trim($_POST['kategori'] ?? '');
  $jam=(int)($_POST['jam_per_minggu'] ?? 0);
  $status=$_POST['status'] ?? 'aktif';

  $stmt2=$conn->prepare("UPDATE mata_pelajaran SET kode_mapel=?, nama_mapel=?, kategori=?, guru_id=?, kelas_id=?, jam_per_minggu=?, status=?, updated_at=NOW() WHERE id=?");
  $stmt2->bind_param("sssiiisi", $kode,$nama,$kategori,$guru_id,$kelas_id,$jam,$status,$id);
  $stmt2->execute();

  set_flash('success','Mata pelajaran berhasil diperbarui.');
  header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Edit Mata Pelajaran</h3>
    <a class="btn btn-outline-dark" href="index.php">Kembali</a>
  </div>
  <?php flash(); ?>
  <div class="card p-3">
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Kode *</label><input class="form-control" name="kode_mapel" value="<?= e($r['kode_mapel']) ?>" required></div>
        <div class="col-md-8"><label class="form-label">Nama *</label><input class="form-control" name="nama_mapel" value="<?= e($r['nama_mapel']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Kelas *</label>
          <select class="form-select" name="kelas_id" required>
            <?php while($k=$kelas->fetch_assoc()): ?>
              <option value="<?= (int)$k['id'] ?>" <?= ((int)$r['kelas_id']==(int)$k['id']?'selected':'') ?>><?= e($k['nama_kelas']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Guru Pengampu</label>
          <select class="form-select" name="guru_id">
            <option value="">-- pilih --</option>
            <?php while($g=$guru->fetch_assoc()): ?>
              <option value="<?= (int)$g['id'] ?>" <?= ((int)$r['guru_id']==(int)$g['id']?'selected':'') ?>><?= e($g['nama_lengkap']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Kategori</label><input class="form-control" name="kategori" value="<?= e($r['kategori']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Jam/Minggu</label><input type="number" class="form-control" name="jam_per_minggu" value="<?= e($r['jam_per_minggu']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="aktif" <?= ($r['status']==='aktif'?'selected':'') ?>>aktif</option><option value="nonaktif" <?= ($r['status']==='nonaktif'?'selected':'') ?>>nonaktif</option></select></div>
      </div>
      <button class="btn btn-dark mt-3">Simpan</button>
    </form>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
