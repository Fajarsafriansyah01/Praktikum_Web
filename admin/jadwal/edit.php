<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$id=(int)($_GET['id'] ?? 0);
$stmt=$conn->prepare("SELECT * FROM jadwal_kelas WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r=$stmt->get_result()->fetch_assoc();
if(!$r){ set_flash('danger','Data tidak ditemukan.'); header("Location: index.php"); exit; }

$kelas=$conn->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
$mapel=$conn->query("SELECT id, nama_mapel FROM mata_pelajaran ORDER BY nama_mapel ASC");
$guru=$conn->query("SELECT id, nama_lengkap FROM users WHERE role='guru' ORDER BY nama_lengkap ASC");

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $hari=$_POST['hari'] ?? 'senin';
  $sesi=(int)($_POST['sesi'] ?? 0);
  $kelas_id=(int)($_POST['kelas_id'] ?? 0);
  $mapel_id=(int)($_POST['mapel_id'] ?? 0);
  $guru_id=$_POST['guru_id']!=='' ? (int)$_POST['guru_id'] : null;
  $ruangan=trim($_POST['ruangan'] ?? '');
  $status=$_POST['status'] ?? 'aktif';

  $stmt2=$conn->prepare("UPDATE jadwal_kelas SET hari=?, sesi=?, mapel_id=?, kelas_id=?, guru_id=?, ruangan=?, status=?, updated_at=NOW() WHERE id=?");
  $stmt2->bind_param("siiiissi",$hari,$sesi,$mapel_id,$kelas_id,$guru_id,$ruangan,$status,$id);
  $stmt2->execute();

  set_flash('success','Jadwal berhasil diperbarui.');
  header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Edit Jadwal</h3>
    <a class="btn btn-outline-dark" href="index.php">Kembali</a>
  </div>
  <?php flash(); ?>
  <div class="card p-3">
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="row g-3">
        <div class="col-md-3"><label class="form-label">Hari</label>
          <select class="form-select" name="hari">
            <?php foreach(['senin','selasa','rabu','kamis','jumat','sabtu'] as $h): ?>
              <option value="<?= e($h) ?>" <?= ($r['hari']===$h?'selected':'') ?>><?= e($h) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2"><label class="form-label">Sesi *</label><input type="number" class="form-control" name="sesi" value="<?= e($r['sesi']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Kelas *</label>
          <select class="form-select" name="kelas_id" required>
            <?php while($k=$kelas->fetch_assoc()): ?><option value="<?= (int)$k['id'] ?>" <?= ((int)$r['kelas_id']==(int)$k['id']?'selected':'') ?>><?= e($k['nama_kelas']) ?></option><?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Mapel *</label>
          <select class="form-select" name="mapel_id" required>
            <?php while($m=$mapel->fetch_assoc()): ?><option value="<?= (int)$m['id'] ?>" <?= ((int)$r['mapel_id']==(int)$m['id']?'selected':'') ?>><?= e($m['nama_mapel']) ?></option><?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Guru</label>
          <select class="form-select" name="guru_id">
            <option value="">-- pilih --</option>
            <?php while($g=$guru->fetch_assoc()): ?><option value="<?= (int)$g['id'] ?>" <?= ((int)$r['guru_id']==(int)$g['id']?'selected':'') ?>><?= e($g['nama_lengkap']) ?></option><?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Ruangan</label><input class="form-control" name="ruangan" value="<?= e($r['ruangan']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="aktif" <?= ($r['status']==='aktif'?'selected':'') ?>>aktif</option><option value="nonaktif" <?= ($r['status']==='nonaktif'?'selected':'') ?>>nonaktif</option></select></div>
      </div>
      <button class="btn btn-dark mt-3">Simpan</button>
    </form>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
