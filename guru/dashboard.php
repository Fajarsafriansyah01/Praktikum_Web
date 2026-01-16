<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
require_login();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<div class="app">
  <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  <main class="content">
    <h3>Dashboard Guru</h3>
    <?php flash(); ?>
    <div class="card p-3">
      <div class="text-muted">Selamat datang</div>
      <div class="fs-5 fw-bold"><?= e($_SESSION['nama'] ?? '-') ?></div>
      <div class="small text-muted">Role: <?= e($_SESSION['role'] ?? '-') ?></div>
    </div>
  </main>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
