<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$sql = "SELECT 
          j.*,
          k.nama_kelas,
          m.nama_mapel,
          u.nama_lengkap AS guru_nama,
          jp.nama_jam,
          jp.jam_mulai,
          jp.jam_selesai
        FROM jadwal_kelas j
        LEFT JOIN kelas k ON j.kelas_id = k.id
        LEFT JOIN mata_pelajaran m ON j.mapel_id = m.id
        LEFT JOIN users u ON j.guru_id = u.id
        LEFT JOIN jam_pelajaran jp ON j.jam_id = jp.id
        ORDER BY FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),
                 jp.jam_mulai ASC,
                 k.nama_kelas ASC,
                 m.nama_mapel ASC,
                 j.id DESC";
$res = $conn->query($sql);
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Jadwal Kelas</h3>
    <a class="btn btn-dark" href="create.php"><i class="fa-solid fa-plus"></i> Tambah</a>
  </div>

  <?php flash(); ?>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Kelas</th>
            <th>Mapel</th>
            <th>Guru</th>
            <th>Status</th>
            <th style="width:90px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while($r=$res->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($r['hari'] ?? '-') ?></td>
              <td>
                <?php
                  $nm = $r['nama_jam'] ?? '';
                  $jm = $r['jam_mulai'] ?? '';
                  $js = $r['jam_selesai'] ?? '';
                  echo e($nm ? ($nm . " ($jm-$js)") : '-');
                ?>
              </td>
              <td><?= e($r['nama_kelas'] ?? '-') ?></td>
              <td><?= e($r['nama_mapel'] ?? '-') ?></td>
              <td><?= e($r['guru_nama'] ?? '-') ?></td>
              <td>
                <span class="badge bg-<?= ($r['status'] ?? 'aktif')==='aktif' ? 'success' : 'secondary' ?>">
                  <?= e($r['status'] ?? '-') ?>
                </span>
              </td>
              <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Hapus jadwal?')"
                   href="delete.php?id=<?= (int)$r['id'] ?>">
                   <i class="fa-solid fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if($no===1): ?>
            <tr><td colspan="8" class="text-center text-muted">Tidak ada data</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
