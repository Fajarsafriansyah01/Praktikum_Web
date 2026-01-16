<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

$q=trim($_GET['q'] ?? '');
$sql="SELECT id,username,nama_lengkap,role,nip,email FROM users WHERE 1=1";
$params=[];$types="";
if($q!==''){ $sql.=" AND (username LIKE ? OR nama_lengkap LIKE ? OR nip LIKE ?)"; $params[]="%$q%"; $params[]="%$q%"; $params[]="%$q%"; $types.="sss"; }
$sql.=" ORDER BY id DESC";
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
    <h3 class="mb-0">Users (Admin & Guru)</h3>
    <a class="btn btn-dark" href="create.php"><i class="fa-solid fa-plus"></i> Tambah</a>
  </div>
  <?php flash(); ?>
  <form class="row g-2 mb-3" method="get">
    <div class="col-md-4"><input class="form-control" name="q" placeholder="Cari username/nama/nip..." value="<?= e($q) ?>"></div>
    <div class="col-md-2"><button class="btn btn-outline-dark w-100">Cari</button></div>
    <div class="col-md-2"><a class="btn btn-outline-secondary w-100" href="index.php">Reset</a></div>
  </form>
  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead><tr><th>#</th><th>Username</th><th>Nama</th><th>NIP</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php $no=1; while($r=$rows->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($r['username']) ?></td>
              <td><?= e($r['nama_lengkap']) ?></td>
              <td><?= e($r['nip']) ?></td>
              <td><?= e($r['email']) ?></td>
              <td><span class="badge bg-<?= ($r['role']==='admin'?'dark':'info') ?>"><?= e($r['role']) ?></span></td>
              <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$r['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                <?php if($r['username']!=='admin'): ?>
                  <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus user?')" href="delete.php?id=<?= (int)$r['id'] ?>"><i class="fa-solid fa-trash"></i></a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if($no===1): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada data</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
