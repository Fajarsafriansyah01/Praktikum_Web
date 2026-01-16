<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

// dropdown siswa
$siswa = $conn->query("SELECT id, nis, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");

// dropdown jadwal
$jadwal = $conn->query("
  SELECT 
    j.id,
    k.nama_kelas,
    m.nama_mapel,
    j.hari
  FROM jadwal_kelas j
  JOIN kelas k ON j.kelas_id = k.id
  JOIN mata_pelajaran m ON j.mapel_id = m.id
  ORDER BY j.hari, k.nama_kelas
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();

  $siswa_id  = (int)($_POST['siswa_id'] ?? 0);
  $jadwal_id = (int)($_POST['jadwal_id'] ?? 0);
  $tanggal   = $_POST['tanggal'] ?? '';
  $status    = $_POST['status'] ?? '';
  $ket       = trim($_POST['keterangan'] ?? '');

  if ($siswa_id <= 0 || $jadwal_id <= 0 || $tanggal === '' || $status === '') {
    set_flash('danger', 'Semua field wajib diisi.');
    header("Location: create.php");
    exit;
  }

  $stmt = $conn->prepare("
    INSERT INTO absensi
    (siswa_id, jadwal_id, tanggal, status, keterangan, created_at, updated_at)
    VALUES (?,?,?,?,?, NOW(), NOW())
  ");
  $stmt->bind_param("iisss", $siswa_id, $jadwal_id, $tanggal, $status, $ket);
  $stmt->execute();
  $stmt->close();

  set_flash('success', 'Absensi berhasil disimpan.');
  header("Location: index.php");
  exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Tambah Absensi</h3>
    <a class="btn btn-outline-dark" href="index.php">Kembali</a>
  </div>

  <?php flash(); ?>

  <div class="card p-3">
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Siswa *</label>
          <select class="form-select" name="siswa_id" required>
            <option value="">-- pilih --</option>
            <?php while($s=$siswa->fetch_assoc()): ?>
              <option value="<?= (int)$s['id'] ?>">
                <?= e($s['nis'].' - '.$s['nama_lengkap']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Jadwal *</label>
          <select class="form-select" name="jadwal_id" required>
            <option value="">-- pilih --</option>
            <?php while($j=$jadwal->fetch_assoc()): ?>
              <option value="<?= (int)$j['id'] ?>">
                <?= e($j['hari'].' | '.$j['nama_kelas'].' | '.$j['nama_mapel']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Tanggal *</label>
          <input type="date" class="form-control" name="tanggal" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Status *</label>
          <select class="form-select" name="status" required>
            <option value="">-- pilih --</option>
            <option value="hadir">hadir</option>
            <option value="izin">izin</option>
            <option value="sakit">sakit</option>
            <option value="alpa">alpa</option>
          </select>
        </div>

        <div class="col-md-12">
          <label class="form-label">Keterangan</label>
          <textarea class="form-control" name="keterangan" rows="2"></textarea>
        </div>
      </div>

      <button class="btn btn-dark mt-3">Simpan</button>
    </form>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
