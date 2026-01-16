<?php
require_once __DIR__ . '/../config/helpers.php';
$u = current_user();
?>
<nav class="sidebar p-3">
  <div class="mb-3">
    <div class="fw-bold fs-5">Manajemen Siswa</div>
    <div class="small text-muted"><?= e($u['nama'] ?? '-') ?> (<?= e($u['role'] ?? '-') ?>)</div>
  </div>

  <a class="nav-link" href="<?= e(base_url('index.php')) ?>">
    <i class="fa-solid fa-gauge"></i> Dashboard
  </a>

  <!-- MASTER DATA -->
  <div class="mt-3 small text-uppercase text-muted d-flex justify-content-between align-items-center"
       style="cursor:pointer" onclick="toggleMenu('master')">
    <span>Master Data</span>
    <i id="icon-master" class="fa-solid fa-chevron-down"></i>
  </div>
  <div id="menu-master" style="display:none;">
    <a class="nav-link" href="<?= e(base_url('admin/siswa/index.php')) ?>"><i class="fa-solid fa-user-graduate"></i> Siswa</a>
    <a class="nav-link" href="<?= e(base_url('admin/kelas/index.php')) ?>"><i class="fa-solid fa-school"></i> Kelas</a>
    <a class="nav-link" href="<?= e(base_url('admin/mapel/index.php')) ?>"><i class="fa-solid fa-book"></i> Mata Pelajaran</a>
    <a class="nav-link" href="<?= e(base_url('admin/jam/index.php')) ?>"><i class="fa-solid fa-clock"></i> Jam Pelajaran</a>
  </div>

  <!-- AKADEMIK -->
  <div class="mt-3 small text-uppercase text-muted d-flex justify-content-between align-items-center"
       style="cursor:pointer" onclick="toggleMenu('akademik')">
    <span>Akademik</span>
    <i id="icon-akademik" class="fa-solid fa-chevron-down"></i>
  </div>
  <div id="menu-akademik" style="display:none;">
    <a class="nav-link" href="<?= e(base_url('admin/jadwal/index.php')) ?>"><i class="fa-solid fa-calendar-days"></i> Jadwal Kelas</a>
    <a class="nav-link" href="<?= e(base_url('admin/absensi/index.php')) ?>"><i class="fa-solid fa-clipboard-check"></i> Absensi</a>
    <a class="nav-link" href="<?= e(base_url('admin/poin/index.php')) ?>"><i class="fa-solid fa-star"></i> Poin</a>
  </div>

  <?php if (($u['role'] ?? '') === 'admin'): ?>

  <!-- LAPORAN -->
  <div class="mt-3 small text-uppercase text-muted d-flex justify-content-between align-items-center"
       style="cursor:pointer" onclick="toggleMenu('laporan')">
    <span>Laporan</span>
    <i id="icon-laporan" class="fa-solid fa-chevron-down"></i>
  </div>
  <div id="menu-laporan" style="display:none;">
    <a class="nav-link" href="<?= e(base_url('admin/Laporan/siswa.php')) ?>"><i class="fa-solid fa-file-pdf"></i> Laporan Siswa</a>
    <a class="nav-link" href="<?= e(base_url('admin/Laporan/absensi.php')) ?>"><i class="fa-solid fa-file-lines"></i> Laporan Absensi</a>
    <a class="nav-link" href="<?= e(base_url('admin/Laporan/jadwal.php')) ?>"><i class="fa-solid fa-calendar"></i> Laporan Jadwal</a>
    <a class="nav-link" href="<?= e(base_url('admin/Laporan/poin.php')) ?>"><i class="fa-solid fa-ranking-star"></i> Laporan Poin</a>
    <a class="nav-link" href="<?= e(base_url('admin/Laporan/guru_mapel.php')) ?>"><i class="fa-solid fa-chalkboard-user"></i> Laporan Guru</a>
  </div>

  <div class="mt-3 small text-uppercase text-muted">Admin</div>
  <a class="nav-link" href="<?= e(base_url('admin/users/index.php')) ?>"><i class="fa-solid fa-users-gear"></i> Users</a>
  <a class="nav-link" href="<?= e(base_url('admin/logs/index.php')) ?>"><i class="fa-solid fa-file-lines"></i> Activity Logs</a>

  <?php endif; ?>

  <div class="mt-4">
    <a class="btn btn-outline-light w-100" href="<?= e(base_url('auth/logout.php')) ?>">
      <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
  </div>
</nav>

<script>
function toggleMenu(name) {
  const menu = document.getElementById('menu-' + name);
  const icon = document.getElementById('icon-' + name);

  if (menu.style.display === 'none' || menu.style.display === '') {
    menu.style.display = 'block';
    icon.classList.remove('fa-chevron-down');
    icon.classList.add('fa-chevron-up');
  } else {
    menu.style.display = 'none';
    icon.classList.remove('fa-chevron-up');
    icon.classList.add('fa-chevron-down');
  }
}
</script>
