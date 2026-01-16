<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();

  $nama_jam    = trim($_POST['nama_jam'] ?? '');
  $jam_mulai   = $_POST['jam_mulai'] ?? '';
  $jam_selesai = $_POST['jam_selesai'] ?? '';
  $status      = $_POST['status'] ?? 'aktif';

  if ($nama_jam === '' || $jam_mulai === '' || $jam_selesai === '') {
    set_flash('danger', 'Nama Jam, Jam Mulai, dan Jam Selesai wajib diisi.');
    header("Location: create.php");
    exit;
  }

  $stmt = $conn->prepare("INSERT INTO jam_pelajaran (nama_jam, jam_mulai, jam_selesai, status, created_at, updated_at)
                          VALUES (?,?,?,?, NOW(), NOW())");
  $stmt->bind_param("ssss", $nama_jam, $jam_mulai, $jam_selesai, $status);
  $stmt->execute();
  $stmt->close();

  set_flash('success', 'Jam pelajaran berhasil ditambahkan.');
  header("Location: index.php");
  exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
  <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
  <main class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Tambah Jam Pelajaran</h3>
      <a class="btn btn-outline-dark" href="index.php">Kembali</a>
    </div>

    <?php flash(); ?>

    <div class="card p-3">
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Nama Jam *</label>
            <input class="form-control" name="nama_jam" placeholder="Jam 1" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Jam Mulai *</label>
            <input type="time" class="form-control" name="jam_mulai" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Jam Selesai *</label>
            <input type="time" class="form-control" name="jam_selesai" required>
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
