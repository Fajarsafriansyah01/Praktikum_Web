<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$kelas = $conn->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
$guru  = $conn->query("SELECT id, nama_lengkap FROM users WHERE role='guru' ORDER BY nama_lengkap ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();

  $kode     = trim($_POST['kode_mapel'] ?? '');
  $nama     = trim($_POST['nama_mapel'] ?? '');
  $kelas_id = (int)($_POST['kelas_id'] ?? 0);

  // guru boleh kosong -> NULL
  $guru_raw = $_POST['guru_id'] ?? '';
  $guru_id  = ($guru_raw !== '') ? (int)$guru_raw : null;

  // ✅ kategori dibatasi supaya tidak "data truncated"
  $kategori = strtolower(trim($_POST['kategori'] ?? ''));
  if (!in_array($kategori, ['', 'wajib', 'pilihan'], true)) {
    $kategori = '';
  }

  $jam    = (int)($_POST['jam_per_minggu'] ?? 0);
  $status = $_POST['status'] ?? 'aktif';

  if ($kode === '' || $nama === '' || $kelas_id <= 0) {
    set_flash('danger', 'Kode, Nama, Kelas wajib diisi.');
    header("Location: create.php");
    exit;
  }

  // Cegah kode mapel dobel
  $cek = $conn->prepare("SELECT id FROM mata_pelajaran WHERE kode_mapel=? LIMIT 1");
  $cek->bind_param("s", $kode);
  $cek->execute();
  $exists = $cek->get_result()->fetch_assoc();
  $cek->close();
  if ($exists) {
    set_flash('danger', 'Kode mapel sudah digunakan.');
    header("Location: create.php");
    exit;
  }

  // INSERT aman untuk guru NULL
  if ($guru_id === null) {
    $stmt = $conn->prepare("INSERT INTO mata_pelajaran
      (kode_mapel, nama_mapel, kategori, guru_id, kelas_id, jam_per_minggu, status, created_at, updated_at)
      VALUES (?,?,?, NULL,?,?,?, NOW(), NOW())");
    $stmt->bind_param("sssiss", $kode, $nama, $kategori, $kelas_id, $jam, $status);
  } else {
    $stmt = $conn->prepare("INSERT INTO mata_pelajaran
      (kode_mapel, nama_mapel, kategori, guru_id, kelas_id, jam_per_minggu, status, created_at, updated_at)
      VALUES (?,?,?,?,?,?,?, NOW(), NOW())");
    $stmt->bind_param("sssiiis", $kode, $nama, $kategori, $guru_id, $kelas_id, $jam, $status);
  }

  $stmt->execute();
  $stmt->close();

  set_flash('success', 'Mata pelajaran berhasil ditambahkan.');
  header("Location: index.php");
  exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
  <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
  <main class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Tambah Mata Pelajaran</h3>
      <a class="btn btn-outline-dark" href="index.php">Kembali</a>
    </div>

    <?php flash(); ?>

    <div class="card p-3">
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Kode *</label>
            <input class="form-control" name="kode_mapel" required>
          </div>

          <div class="col-md-8">
            <label class="form-label">Nama *</label>
            <input class="form-control" name="nama_mapel" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Kelas *</label>
            <select class="form-select" name="kelas_id" required>
              <option value="">-- pilih --</option>
              <?php while ($k = $kelas->fetch_assoc()): ?>
                <option value="<?= (int)$k['id'] ?>"><?= e($k['nama_kelas']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Guru Pengampu</label>
            <select class="form-select" name="guru_id">
              <option value="">-- pilih --</option>
              <?php while ($g = $guru->fetch_assoc()): ?>
                <option value="<?= (int)$g['id'] ?>"><?= e($g['nama_lengkap']) ?></option>
              <?php endwhile; ?>
            </select>
            <div class="small text-muted mt-1">Boleh dikosongkan (opsional).</div>
          </div>

          <!-- ✅ FIX: kategori pakai dropdown -->
          <div class="col-md-4">
            <label class="form-label">Kategori</label>
            <select class="form-select" name="kategori">
              <option value="">-- pilih --</option>
              <option value="wajib">wajib</option>
              <option value="pilihan">pilihan</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Jam/Minggu</label>
            <input type="number" class="form-control" name="jam_per_minggu" value="0" min="0">
          </div>

          <div class="col-md-4">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="aktif">aktif</option>
              <option value="nonaktif">nonaktif</option>
            </select>
          </div>
        </div>

        <button class="btn btn-dark mt-3">Simpan</button>
      </form>
    </div>
  </main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
