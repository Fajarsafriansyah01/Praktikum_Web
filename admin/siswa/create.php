<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$kelasOpt = $conn->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC");

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();

    $nisn = trim($_POST['nisn'] ?? '');
    $nis  = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? 'L';
    $kelas_id = (int)($_POST['kelas_id'] ?? 0);
    $tgl = $_POST['tanggal_lahir'] ?? null;
    $alamat = trim($_POST['alamat'] ?? '');
    $telp = trim($_POST['no_telepon'] ?? '');
    $status = $_POST['status'] ?? 'aktif';

    if ($nisn==='' || $nis==='' || $nama==='' || $kelas_id<=0) {
        set_flash('danger','NISN, NIS, Nama, dan Kelas wajib diisi.');
        header("Location: create.php"); exit;
    }

    // Cegah duplikat NIS / NISN
    $cek = $conn->prepare("SELECT id FROM siswa WHERE nisn = ? OR nis = ? LIMIT 1");
    $cek->bind_param("ss", $nisn, $nis);
    $cek->execute();
    $exists = $cek->get_result()->fetch_assoc();
    $cek->close();

    if ($exists) {
        set_flash('danger','NISN atau NIS sudah terdaftar.');
        header("Location: create.php"); exit;
    }

    $fotoName = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error']===UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allow = ['jpg','jpeg','png','webp'];
        if (!in_array($ext, $allow)) { set_flash('danger','Format foto harus jpg/jpeg/png/webp'); header("Location: create.php"); exit; }
        if ($_FILES['foto']['size'] > 2*1024*1024) { set_flash('danger','Ukuran foto maksimal 2MB'); header("Location: create.php"); exit; }

        $fotoName = 'siswa_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destDir = __DIR__ . '/../../uploads';
        if (!is_dir($destDir)) mkdir($destDir, 0777, true);
        move_uploaded_file($_FILES['foto']['tmp_name'], $destDir . '/' . $fotoName);
    }

    $stmt = $conn->prepare("INSERT INTO siswa
        (nisn, nis, nama_lengkap, jenis_kelamin, kelas_id, tanggal_lahir, alamat, no_telepon, foto, status,
         total_poin_prestasi, total_poin_pelanggaran, created_at, updated_at)
        VALUES (?,?,?,?,?,?,?,?,?,?,0,0,NOW(),NOW())");

    $stmt->bind_param("ssssisssss", $nisn, $nis, $nama, $jk, $kelas_id, $tgl, $alamat, $telp, $fotoName, $status);
    $stmt->execute();

    // ✅ ACTIVITY LOG (tabel & ref akan terisi)
    $last_id = $conn->insert_id;
    if (function_exists('activity_log')) {
        activity_log('CREATE', 'siswa', $last_id, 'Tambah siswa baru');
    }

    $stmt->close();

    set_flash('success','Data siswa berhasil ditambahkan.');
    header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
  <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
  <main class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Tambah Siswa</h3>
      <a class="btn btn-outline-dark" href="index.php">Kembali</a>
    </div>
    <?php flash(); ?>
    <div class="card p-3">
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="row g-3">

          <div class="col-md-4">
            <label class="form-label">NISN *</label>
            <input class="form-control" name="nisn" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">NIS *</label>
            <input class="form-control" name="nis" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Jenis Kelamin</label>
            <select class="form-select" name="jenis_kelamin">
              <option value="L">L</option>
              <option value="P">P</option>
            </select>
          </div>

          <div class="col-md-8">
            <label class="form-label">Nama Lengkap *</label>
            <input class="form-control" name="nama_lengkap" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Kelas *</label>
            <select class="form-select" name="kelas_id" required>
              <option value="">-- pilih --</option>
              <?php while($k=$kelasOpt->fetch_assoc()): ?>
                <option value="<?= (int)$k['id'] ?>"><?= e($k['nama_kelas']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" name="tanggal_lahir">
          </div>

          <div class="col-md-6">
            <label class="form-label">No. Telepon</label>
            <input class="form-control" name="no_telepon">
          </div>

          <div class="col-md-6">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="aktif">aktif</option>
              <option value="nonaktif">nonaktif</option>
            </select>
          </div>

          <div class="col-md-12">
            <label class="form-label">Alamat</label>
            <textarea class="form-control" name="alamat" rows="3"></textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label">Foto (opsional)</label>
            <input type="file" class="form-control" name="foto" accept="image/*">
            <div class="small text-muted mt-1">Max 2MB, jpg/jpeg/png/webp</div>
          </div>

        </div>
        <button class="btn btn-dark mt-3">Simpan</button>
      </form>
    </div>
  </main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
