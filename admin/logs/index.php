<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

$res = $conn->query("SELECT l.*, u.nama_lengkap FROM activity_logs l LEFT JOIN users u ON l.user_id=u.id ORDER BY l.id DESC LIMIT 200");
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Activity Logs</h3>
    <div class="small text-muted">Menampilkan 200 log terakhir</div>
  </div>
  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead><tr><th>#</th><th>Waktu</th><th>User</th><th>Aksi</th><th>Tabel</th><th>Ref</th><th>IP</th></tr></thead>
        <tbody>
          <?php $no=1; while($r=$res->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($r['created_at']) ?></td>
              <td><?= e($r['nama_lengkap'] ?? '-') ?></td>
              <td><?= e($r['aksi']) ?></td>
              <td><?= e($r['tabel']) ?></td>
              <td><?= e($r['ref_id']) ?></td>
              <td><?= e($r['ip_address']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
