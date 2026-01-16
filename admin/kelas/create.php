<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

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

  if($kode==='' || $nama===''){ set_flash('danger','Kode & Nama kelas wajib diisi.'); header("Location: create.php"); exit; }

  $stmt=$conn->prepare("INSERT INTO kelas (kode_kelas,nama_kelas,tingkat,jurusan,wali_kelas_id,kapasitas,ruangan,status,created_at,updated_at) VALUES (?,?,?,?,?,?,?, ?,NOW(),NOW())");
  // bind wali as i with nullable: use bind_param doesn't support null directly with i? it does if variable is null.
  $stmt->bind_param("ssssiiss", $kode,$nama,$tingkat,$jurusan,$wali,$kap,$ruang,$status);
  $stmt->execute();

  set_flash('success','Kelas berhasil ditambahkan.');
  header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Tambah Kelas</h3>
    <a class="btn btn-outline-dark" href="index.php">Kembali</a>
  </div>
  <?php flash(); ?>
  <div class="card p-3">
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Kode Kelas *</label><input class="form-control" name="kode_kelas" required></div>
        <div class="col-md-8"><label class="form-label">Nama Kelas *</label><input class="form-control" name="nama_kelas" required></div>
        <div class="col-md-4"><label class="form-label">Tingkat</label><input class="form-control" name="tingkat" placeholder="X / XI / XII"></div>
        <div class="col-md-4"><label class="form-label">Jurusan</label><input class="form-control" name="jurusan"></div>
        <div class="col-md-4"><label class="form-label">Wali Kelas</label>
          <select class="form-select" name="wali_kelas_id">
            <option value="">-- pilih --</option>
            <?php while($g=$guru->fetch_assoc()): ?>
              <option value="<?= (int)$g['id'] ?>"><?= e($g['nama_lengkap']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Kapasitas</label><input type="number" class="form-control" name="kapasitas" value="0"></div>
        <div class="col-md-4"><label class="form-label">Ruangan</label><input class="form-control" name="ruangan"></div>
        <div class="col-md-4"><label class="form-label">Status</label>
          <select class="form-select" name="status"><option value="aktif">aktif</option><option value="nonaktif">nonaktif</option></select>
        </div>
      </div>
      <button class="btn btn-dark mt-3">Simpan</button>
    </form>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
