<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$res = $conn->query("SELECT * FROM jam_pelajaran ORDER BY jam_mulai ASC, id ASC");
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Jam Pelajaran</h3>
    <a class="btn btn-dark" href="create.php"><i class="fa-solid fa-plus"></i> Tambah</a>
  </div>

  <?php flash(); ?>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Nama Jam</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Status</th>
            <th style="width:90px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while($r=$res->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($r['nama_jam'] ?? '-') ?></td>
              <td><?= e($r['jam_mulai'] ?? '-') ?></td>
              <td><?= e($r['jam_selesai'] ?? '-') ?></td>
              <td>
                <span class="badge bg-<?= ($r['status'] ?? 'aktif')==='aktif' ? 'success' : 'secondary' ?>">
                  <?= e($r['status'] ?? '-') ?>
                </span>
              </td>
              <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Hapus jam pelajaran?')"
                   href="delete.php?id=<?= (int)$r['id'] ?>">
                  <i class="fa-solid fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if($no===1): ?>
            <tr><td colspan="6" class="text-center text-muted">Tidak ada data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
