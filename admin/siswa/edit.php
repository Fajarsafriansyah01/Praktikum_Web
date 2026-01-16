<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM siswa WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if(!$r){ set_flash('danger','Data tidak ditemukan.'); header("Location: index.php"); exit; }

$kelasOpt = $conn->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC");

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();

    $nis = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? 'L';
    $kelas_id = (int)($_POST['kelas_id'] ?? 0);
    $tgl = $_POST['tanggal_lahir'] ?? null;
    $alamat = trim($_POST['alamat'] ?? '');
    $telp = trim($_POST['no_telepon'] ?? '');
    $status = $_POST['status'] ?? 'aktif';

    if ($nis==='' || $nama==='' || $kelas_id<=0) {
        set_flash('danger','NIS, Nama, dan Kelas wajib diisi.');
        header("Location: edit.php?id=".$id); exit;
    }

    $fotoName = $r['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error']===UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png','webp'];
        if (!in_array($ext, $allow)) { set_flash('danger','Format foto harus jpg/jpeg/png/webp'); header("Location: edit.php?id=".$id); exit; }
        if ($_FILES['foto']['size'] > 2*1024*1024) { set_flash('danger','Ukuran foto maksimal 2MB'); header("Location: edit.php?id=".$id); exit; }

        $fotoNameNew = 'siswa_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destDir = __DIR__ . '/../../uploads';
        if (!is_dir($destDir)) mkdir($destDir, 0777, true);
        move_uploaded_file($_FILES['foto']['tmp_name'], $destDir . '/' . $fotoNameNew);

        if (!empty($fotoName) && file_exists($destDir . '/' . $fotoName)) @unlink($destDir . '/' . $fotoName);
        $fotoName = $fotoNameNew;
    }

    $stmt = $conn->prepare("UPDATE siswa SET nis=?, nama_lengkap=?, jenis_kelamin=?, kelas_id=?, tanggal_lahir=?, alamat=?, no_telepon=?, foto=?, status=?, updated_at=NOW() WHERE id=?");
    $stmt->bind_param("sssisssssi", $nis, $nama, $jk, $kelas_id, $tgl, $alamat, $telp, $fotoName, $status, $id);
    $stmt->execute();

    set_flash('success','Data siswa berhasil diperbarui.');
    header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
  <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
  <main class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Edit Siswa</h3>
      <a class="btn btn-outline-dark" href="index.php">Kembali</a>
    </div>
    <?php flash(); ?>
    <div class="card p-3">
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">NIS *</label>
            <input class="form-control" name="nis" value="<?= e($r['nis']) ?>" required>
          </div>
          <div class="col-md-8">
            <label class="form-label">Nama Lengkap *</label>
            <input class="form-control" name="nama_lengkap" value="<?= e($r['nama_lengkap']) ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Jenis Kelamin</label>
            <select class="form-select" name="jenis_kelamin">
              <option value="L" <?= ($r['jenis_kelamin']==='L'?'selected':'') ?>>L</option>
              <option value="P" <?= ($r['jenis_kelamin']==='P'?'selected':'') ?>>P</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Kelas *</label>
            <select class="form-select" name="kelas_id" required>
              <?php while($k=$kelasOpt->fetch_assoc()): ?>
                <option value="<?= (int)$k['id'] ?>" <?= ((int)$r['kelas_id']==(int)$k['id']?'selected':'') ?>><?= e($k['nama_kelas']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" name="tanggal_lahir" value="<?= e($r['tanggal_lahir']) ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">No. Telepon</label>
            <input class="form-control" name="no_telepon" value="<?= e($r['no_telepon']) ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="aktif" <?= ($r['status']==='aktif'?'selected':'') ?>>aktif</option>
              <option value="nonaktif" <?= ($r['status']==='nonaktif'?'selected':'') ?>>nonaktif</option>
            </select>
          </div>
          <div class="col-md-12">
            <label class="form-label">Alamat</label>
            <textarea class="form-control" name="alamat" rows="3"><?= e($r['alamat']) ?></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Ganti Foto</label>
            <input type="file" class="form-control" name="foto" accept="image/*">
            <?php if(!empty($r['foto'])): ?>
              <div class="mt-2"><img class="img-thumb" src="<?= e(base_url('uploads/'.$r['foto'])) ?>" alt="foto"></div>
            <?php endif; ?>
          </div>
        </div>
        <button class="btn btn-dark mt-3">Simpan</button>
      </form>
    </div>
  </main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
