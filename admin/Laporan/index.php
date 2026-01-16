<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Laporan</h3>
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card p-3">
        <div class="fw-bold">1) Laporan Data Siswa</div>
        <div class="text-muted small">Filter kelas & status</div>
        <a class="btn btn-dark mt-2" href="siswa.php">Buka</a>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card p-3">
        <div class="fw-bold">2) Laporan Jadwal Kelas</div>
        <div class="text-muted small">Filter kelas & hari</div>
        <a class="btn btn-dark mt-2" href="jadwal.php">Buka</a>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card p-3">
        <div class="fw-bold">3) Laporan Rekap Absensi</div>
        <div class="text-muted small">Filter tanggal & kelas/siswa</div>
        <a class="btn btn-dark mt-2" href="absensi.php">Buka</a>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card p-3">
        <div class="fw-bold">4) Laporan Poin (Prestasi & Pelanggaran)</div>
        <div class="text-muted small">Filter siswa & periode</div>
        <a class="btn btn-dark mt-2" href="poin.php">Buka</a>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card p-3">
        <div class="fw-bold">5) Laporan Guru & Mapel</div>
        <div class="text-muted small">Filter guru/kelas</div>
        <a class="btn btn-dark mt-2" href="guru_mapel.php">Buka</a>
      </div>
    </div>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
