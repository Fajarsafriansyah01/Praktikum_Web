<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$siswa=$conn->query("SELECT id, nis, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $siswa_id=(int)($_POST['siswa_id'] ?? 0);
  $jenis=trim($_POST['jenis_pelanggaran'] ?? '');
  $poin=(int)($_POST['poin'] ?? 0);
  $tanggal=$_POST['tanggal'] ?? date('Y-m-d');
  $ket=trim($_POST['keterangan'] ?? '');

  if($siswa_id<=0 || $jenis==='' ){ set_flash('danger','Siswa & jenis pelanggaran wajib diisi.'); header("Location: pelanggaran_create.php"); exit; }

  $created_by=$_SESSION['user_id'] ?? null;

  $stmt=$conn->prepare("INSERT INTO poin_pelanggaran (siswa_id,jenis_pelanggaran,poin,tanggal,keterangan,created_by,created_at,updated_at) VALUES (?,?,?,?,?,?,NOW(),NOW())");
  $stmt->bind_param(
  "isissi",
  $siswa_id,
  $jenis,
  $poin,
  $tanggal,
  $ket,
  $created_by
);

  $stmt->execute();

  $conn->query("UPDATE siswa SET total_poin_pelanggaran = (SELECT IFNULL(SUM(poin),0) FROM poin_pelanggaran WHERE siswa_id={$siswa_id}) WHERE id={$siswa_id}");

  set_flash('success','Pelanggaran berhasil ditambahkan.');
  header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Tambah Pelanggaran</h3>
    <a class="btn btn-outline-dark" href="index.php">Kembali</a>
  </div>
  <?php flash(); ?>
  <div class="card p-3">
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Siswa *</label>
          <select class="form-select" name="siswa_id" required>
            <option value="">-- pilih --</option>
            <?php while($s=$siswa->fetch_assoc()): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['nis'].' - '.$s['nama_lengkap']) ?></option><?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Tanggal</label><input type="date" class="form-control" name="tanggal" value="<?= e(date('Y-m-d')) ?>"></div>
        <div class="col-md-8"><label class="form-label">Jenis Pelanggaran *</label><input class="form-control" name="jenis_pelanggaran" required></div>
        <div class="col-md-4"><label class="form-label">Poin</label><input type="number" class="form-control" name="poin" value="0"></div>
        <div class="col-md-12"><label class="form-label">Keterangan</label><textarea class="form-control" name="keterangan" rows="2"></textarea></div>
      </div>
      <button class="btn btn-dark mt-3">Simpan</button>
    </form>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
