<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$prestasi = $conn->query("SELECT p.id, p.tanggal, p.nama_prestasi, p.poin, s.nis, s.nama_lengkap
                          FROM poin_prestasi p
                          LEFT JOIN siswa s ON p.siswa_id=s.id
                          ORDER BY p.id DESC LIMIT 200");
$pelanggaran = $conn->query("SELECT p.id, p.tanggal, p.jenis_pelanggaran, p.poin, s.nis, s.nama_lengkap
                             FROM poin_pelanggaran p
                             LEFT JOIN siswa s ON p.siswa_id=s.id
                             ORDER BY p.id DESC LIMIT 200");
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Poin Prestasi & Pelanggaran</h3>
    <div class="d-flex gap-2">
      <a class="btn btn-dark" href="prestasi_create.php"><i class="fa-solid fa-plus"></i> Prestasi</a>
      <a class="btn btn-outline-dark" href="pelanggaran_create.php"><i class="fa-solid fa-plus"></i> Pelanggaran</a>
    </div>
  </div>
  <?php flash(); ?>

  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card p-3">
        <div class="fw-bold mb-2">Prestasi (200 terakhir)</div>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead><tr><th>#</th><th>Tgl</th><th>Siswa</th><th>Prestasi</th><th>Poin</th><th></th></tr></thead>
            <tbody>
              <?php $no=1; while($r=$prestasi->fetch_assoc()): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= e($r['tanggal']) ?></td>
                  <td><?= e($r['nis'].' - '.$r['nama_lengkap']) ?></td>
                  <td><?= e($r['nama_prestasi']) ?></td>
                  <td><?= e($r['poin']) ?></td>
                  <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus prestasi?')" href="prestasi_delete.php?id=<?= (int)$r['id'] ?>"><i class="fa-solid fa-trash"></i></a>
                  </td>
                </tr>
              <?php endwhile; ?>
              <?php if($no===1): ?><tr><td colspan="6" class="text-center text-muted">Belum ada</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card p-3">
        <div class="fw-bold mb-2">Pelanggaran (200 terakhir)</div>
        <div class="table-responsive">
          <table class="table table-sm table-striped align-middle">
            <thead><tr><th>#</th><th>Tgl</th><th>Siswa</th><th>Pelanggaran</th><th>Poin</th><th></th></tr></thead>
            <tbody>
              <?php $no=1; while($r=$pelanggaran->fetch_assoc()): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= e($r['tanggal']) ?></td>
                  <td><?= e($r['nis'].' - '.$r['nama_lengkap']) ?></td>
                  <td><?= e($r['jenis_pelanggaran']) ?></td>
                  <td><?= e($r['poin']) ?></td>
                  <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pelanggaran?')" href="pelanggaran_delete.php?id=<?= (int)$r['id'] ?>"><i class="fa-solid fa-trash"></i></a>
                  </td>
                </tr>
              <?php endwhile; ?>
              <?php if($no===1): ?><tr><td colspan="6" class="text-center text-muted">Belum ada</td></tr><?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
