<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$id=(int)($_GET['id'] ?? 0);
$stmt=$conn->prepare("SELECT * FROM kelas WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r=$stmt->get_result()->fetch_assoc();
if(!$r){ set_flash('danger','Data tidak ditemukan.'); header("Location: index.php"); exit; }

$guru = $conn->query("SELECT id, nama_lengkap FROM users WHERE role='guru' ORDER BY nama_lengkap ASC");

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $kode=trim($_POST['kode_kelas'] ?? '');
  $nama=trim($_POST['nama_kelas'] ?? '');
  $tingkat=trim($_POST['tingkat'] ?? '');
  $jurusan=trim($_POST['jurusan'] ?? '');
  $wali = $_POST['wali_kelas_id']!=='' ? (int)$_POST['wali_kelas_id'] : null;
  $kap = (int)($_POST['kapasitas'] ?? 0);
  $ruang=trim($_POST['ruangan'] ?? '');
  $status=$_POST['status'] ?? 'aktif';

  $stmt2=$conn->prepare("UPDATE kelas SET kode_kelas=?, nama_kelas=?, tingkat=?, jurusan=?, wali_kelas_id=?, kapasitas=?, ruangan=?, status=?, updated_at=NOW() WHERE id=?");
  $stmt2->bind_param("ssssiissi", $kode,$nama,$tingkat,$jurusan,$wali,$kap,$ruang,$status,$id);
  $stmt2->execute();

  set_flash('success','Kelas berhasil diperbarui.');
  header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Edit Kelas</h3>
    <a class="btn btn-outline-dark" href="index.php">Kembali</a>
  </div>
  <?php flash(); ?>
  <div class="card p-3">
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Kode Kelas *</label><input class="form-control" name="kode_kelas" value="<?= e($r['kode_kelas']) ?>" required></div>
        <div class="col-md-8"><label class="form-label">Nama Kelas *</label><input class="form-control" name="nama_kelas" value="<?= e($r['nama_kelas']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Tingkat</label><input class="form-control" name="tingkat" value="<?= e($r['tingkat']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Jurusan</label><input class="form-control" name="jurusan" value="<?= e($r['jurusan']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Wali Kelas</label>
          <select class="form-select" name="wali_kelas_id">
            <option value="">-- pilih --</option>
            <?php while($g=$guru->fetch_assoc()): ?>
              <option value="<?= (int)$g['id'] ?>" <?= ((int)$r['wali_kelas_id']==(int)$g['id']?'selected':'') ?>><?= e($g['nama_lengkap']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Kapasitas</label><input type="number" class="form-control" name="kapasitas" value="<?= e($r['kapasitas']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Ruangan</label><input class="form-control" name="ruangan" value="<?= e($r['ruangan']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Status</label>
          <select class="form-select" name="status"><option value="aktif" <?= ($r['status']==='aktif'?'selected':'') ?>>aktif</option><option value="nonaktif" <?= ($r['status']==='nonaktif'?'selected':'') ?>>nonaktif</option></select>
        </div>
      </div>
      <button class="btn btn-dark mt-3">Simpan</button>
    </form>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
