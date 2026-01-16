<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$kelas = $conn->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
$mapel = $conn->query("SELECT id, nama_mapel FROM mata_pelajaran ORDER BY nama_mapel ASC");
$guru  = $conn->query("SELECT id, nama_lengkap FROM users WHERE role='guru' ORDER BY nama_lengkap ASC");
$jam   = $conn->query("SELECT id, nama_jam, jam_mulai, jam_selesai FROM jam_pelajaran WHERE status='aktif' ORDER BY jam_mulai ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();

  $hari     = $_POST['hari'] ?? 'Senin';
  $kelas_id = (int)($_POST['kelas_id'] ?? 0);
  $mapel_id = (int)($_POST['mapel_id'] ?? 0);
  $jam_id   = (int)($_POST['jam_id'] ?? 0);

  $guru_raw = $_POST['guru_id'] ?? '';
  $guru_id  = ($guru_raw !== '') ? (int)$guru_raw : null;

  $status   = $_POST['status'] ?? 'aktif';

  if ($kelas_id <= 0 || $mapel_id <= 0 || $jam_id <= 0 || $hari === '') {
    set_flash('danger', 'Hari, Kelas, Mapel, dan Jam wajib diisi.');
    header("Location: create.php"); exit;
  }

  // INSERT aman kalau guru kosong (NULL)
  if ($guru_id === null) {
    $stmt = $conn->prepare("
      INSERT INTO jadwal_kelas
      (kelas_id, mapel_id, guru_id, jam_id, hari, status, created_at, updated_at)
      VALUES (?, ?, NULL, ?, ?, ?, NOW(), NOW())
    ");
    $stmt->bind_param("iiiss", $kelas_id, $mapel_id, $jam_id, $hari, $status);
  } else {
    $stmt = $conn->prepare("
      INSERT INTO jadwal_kelas
      (kelas_id, mapel_id, guru_id, jam_id, hari, status, created_at, updated_at)
      VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");
    $stmt->bind_param("iiiiss", $kelas_id, $mapel_id, $guru_id, $jam_id, $hari, $status);
  }

  $stmt->execute();
  $stmt->close();

  set_flash('success', 'Jadwal berhasil ditambahkan.');
  header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
  <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
  <main class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Tambah Jadwal Kelas</h3>
      <a class="btn btn-outline-dark" href="index.php">Kembali</a>
    </div>

    <?php flash(); ?>

    <div class="card p-3">
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Hari *</label>
            <select class="form-select" name="hari" required>
              <?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h): ?>
                <option value="<?= e($h) ?>"><?= e($h) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Jam *</label>
            <select class="form-select" name="jam_id" required>
              <option value="">-- pilih --</option>
              <?php while($j=$jam->fetch_assoc()): ?>
                <option value="<?= (int)$j['id'] ?>">
                  <?= e($j['nama_jam'].' ('.$j['jam_mulai'].'-'.$j['jam_selesai'].')') ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Kelas *</label>
            <select class="form-select" name="kelas_id" required>
              <option value="">-- pilih --</option>
              <?php while($k=$kelas->fetch_assoc()): ?>
                <option value="<?= (int)$k['id'] ?>"><?= e($k['nama_kelas']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Mapel *</label>
            <select class="form-select" name="mapel_id" required>
              <option value="">-- pilih --</option>
              <?php while($m=$mapel->fetch_assoc()): ?>
                <option value="<?= (int)$m['id'] ?>"><?= e($m['nama_mapel']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Guru</label>
            <select class="form-select" name="guru_id">
              <option value="">-- pilih --</option>
              <?php while($g=$guru->fetch_assoc()): ?>
                <option value="<?= (int)$g['id'] ?>"><?= e($g['nama_lengkap']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-3">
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
