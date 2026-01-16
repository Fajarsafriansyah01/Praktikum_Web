<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$q = trim($_GET['q'] ?? '');
$sql = "SELECT k.*, u.nama_lengkap AS wali FROM kelas k LEFT JOIN users u ON k.wali_kelas_id=u.id";
$params=[];$types="";
if($q!==''){ $sql.=" WHERE k.nama_kelas LIKE ? OR k.kode_kelas LIKE ?"; $params[]="%$q%"; $params[]="%$q%"; $types.="ss"; }
$sql.=" ORDER BY k.id DESC";
$stmt=$conn->prepare($sql);
if($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$rows=$stmt->get_result();
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
  <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
  <main class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Manajemen Kelas</h3>
      <a class="btn btn-dark" href="create.php"><i class="fa-solid fa-plus"></i> Tambah</a>
    </div>
    <?php flash(); ?>
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-4"><input class="form-control" name="q" placeholder="Cari kode/nama kelas..." value="<?= e($q) ?>"></div>
      <div class="col-md-2"><button class="btn btn-outline-dark w-100">Cari</button></div>
      <div class="col-md-2"><a class="btn btn-outline-secondary w-100" href="index.php">Reset</a></div>
    </form>
    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead><tr>
            <th>#</th><th>Kode</th><th>Nama</th><th>Tingkat</th><th>Jurusan</th><th>Wali Kelas</th><th>Kapasitas</th><th>Status</th><th>Aksi</th>
          </tr></thead>
          <tbody>
            <?php $no=1; while($r=$rows->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= e($r['kode_kelas']) ?></td>
                <td><?= e($r['nama_kelas']) ?></td>
                <td><?= e($r['tingkat']) ?></td>
                <td><?= e($r['jurusan']) ?></td>
                <td><?= e($r['wali'] ?? '-') ?></td>
                <td><?= e($r['kapasitas']) ?></td>
                <td><span class="badge bg-<?= ($r['status']==='aktif'?'success':'secondary') ?>"><?= e($r['status']) ?></span></td>
                <td class="text-nowrap">
                  <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$r['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                  <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data kelas?')" href="delete.php?id=<?= (int)$r['id'] ?>"><i class="fa-solid fa-trash"></i></a>
                </td>
              </tr>
            <?php endwhile; ?>
            <?php if($no===1): ?><tr><td colspan="9" class="text-center text-muted">Tidak ada data</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
