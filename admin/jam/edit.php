<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$id=(int)($_GET['id'] ?? 0);
$stmt=$conn->prepare("SELECT * FROM jam_pelajaran WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r=$stmt->get_result()->fetch_assoc();
if(!$r){ set_flash('danger','Data tidak ditemukan.'); header("Location: index.php"); exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $sesi=(int)($_POST['sesi'] ?? 0);
  $mulai=$_POST['jam_mulai'] ?? '';
  $selesai=$_POST['jam_selesai'] ?? '';
  $hari=$_POST['hari'] ?? 'senin';
  $jenis=$_POST['jenis'] ?? 'reguler';
  $ket=trim($_POST['keterangan'] ?? '');
  $status=$_POST['status'] ?? 'aktif';

  $stmt2=$conn->prepare("UPDATE jam_pelajaran SET sesi=?, jam_mulai=?, jam_selesai=?, keterangan=?, jenis=?, hari=?, status=?, updated_at=NOW() WHERE id=?");
  $stmt2->bind_param("issssssi",$sesi,$mulai,$selesai,$ket,$jenis,$hari,$status,$id);
  $stmt2->execute();

  set_flash('success','Jam pelajaran berhasil diperbarui.');
  header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Edit Jam Pelajaran</h3>
    <a class="btn btn-outline-dark" href="index.php">Kembali</a>
  </div>
  <?php flash(); ?>
  <div class="card p-3">
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="row g-3">
        <div class="col-md-2"><label class="form-label">Sesi *</label><input type="number" class="form-control" name="sesi" value="<?= e($r['sesi']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Jam Mulai *</label><input type="time" class="form-control" name="jam_mulai" value="<?= e($r['jam_mulai']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">Jam Selesai *</label><input type="time" class="form-control" name="jam_selesai" value="<?= e($r['jam_selesai']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Hari</label>
          <select class="form-select" name="hari">
            <?php foreach(['senin','selasa','rabu','kamis','jumat','sabtu'] as $h): ?>
              <option value="<?= e($h) ?>" <?= ($r['hari']===$h?'selected':'') ?>><?= e($h) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Jenis</label><input class="form-control" name="jenis" value="<?= e($r['jenis']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="aktif" <?= ($r['status']==='aktif'?'selected':'') ?>>aktif</option><option value="nonaktif" <?= ($r['status']==='nonaktif'?'selected':'') ?>>nonaktif</option></select></div>
        <div class="col-md-12"><label class="form-label">Keterangan</label><textarea class="form-control" name="keterangan" rows="2"><?= e($r['keterangan']) ?></textarea></div>
      </div>
      <button class="btn btn-dark mt-3">Simpan</button>
    </form>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
