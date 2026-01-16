<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$sql = "SELECT 
          a.*,
          s.nis,
          s.nama_lengkap AS nama_siswa,
          m.nama_mapel,
          k.nama_kelas,
          u.nama_lengkap AS guru_nama,
          j.hari
        FROM absensi a
        LEFT JOIN siswa s ON a.siswa_id = s.id
        LEFT JOIN jadwal_kelas j ON a.jadwal_id = j.id
        LEFT JOIN mata_pelajaran m ON j.mapel_id = m.id
        LEFT JOIN kelas k ON j.kelas_id = k.id
        LEFT JOIN users u ON j.guru_id = u.id
        ORDER BY a.tanggal DESC, a.id DESC";

$res = $conn->query($sql);
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Absensi</h3>
    <a class="btn btn-dark" href="create.php"><i class="fa-solid fa-plus"></i> Tambah</a>
  </div>

  <?php flash(); ?>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Tanggal</th>
            <th>Hari</th>
            <th>Kelas</th>
            <th>Siswa</th>
            <th>Mapel</th>
            <th>Status</th>
            <th>Guru</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while($r=$res->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($r['tanggal']) ?></td>
              <td><?= e($r['hari'] ?? '-') ?></td>
              <td><?= e($r['nama_kelas'] ?? '-') ?></td>
              <td><?= e(($r['nis'] ?? '-').' - '.($r['nama_siswa'] ?? '-')) ?></td>
              <td><?= e($r['nama_mapel'] ?? '-') ?></td>
              <td><span class="badge bg-secondary"><?= e($r['status']) ?></span></td>
              <td><?= e($r['guru_nama'] ?? '-') ?></td>
              <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Hapus absensi?')"
                   href="delete.php?id=<?= (int)$r['id'] ?>">
                   <i class="fa-solid fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if($no===1): ?>
            <tr><td colspan="9" class="text-center text-muted">Tidak ada data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
