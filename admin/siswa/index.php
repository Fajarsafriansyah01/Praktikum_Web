<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$q = trim($_GET['q'] ?? '');
$kelas = trim($_GET['kelas'] ?? '');

$sql = "SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.kelas_id=k.id WHERE 1=1";
$params=[]; $types="";

if ($q !== '') { $sql .= " AND (s.nis LIKE ? OR s.nama_lengkap LIKE ?)"; $params[]="%$q%"; $params[]="%$q%"; $types.="ss"; }
if ($kelas !== '') { $sql .= " AND s.kelas_id = ?"; $params[]=(int)$kelas; $types.="i"; }
$sql .= " ORDER BY s.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) $stmt->bind_param($types, ...$params);
$stmt->execute();
$rows = $stmt->get_result();

$kelasOpt = $conn->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
  <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
  <main class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Manajemen Siswa</h3>
      <a class="btn btn-dark" href="create.php"><i class="fa-solid fa-plus"></i> Tambah</a>
    </div>

    <?php flash(); ?>

    <form class="row g-2 mb-3" method="get">
      <div class="col-md-4">
        <input class="form-control" name="q" placeholder="Cari NIS / Nama..." value="<?= e($q) ?>">
      </div>
      <div class="col-md-3">
        <select class="form-select" name="kelas">
          <option value="">Semua Kelas</option>
          <?php while($k=$kelasOpt->fetch_assoc()): ?>
            <option value="<?= (int)$k['id'] ?>" <?= ($kelas==(string)$k['id']?'selected':'') ?>><?= e($k['nama_kelas']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-outline-dark w-100">Filter</button>
      </div>
      <div class="col-md-3 text-end">
        <a class="btn btn-outline-secondary w-100" href="index.php">Reset</a>
      </div>
    </form>

    <div class="card p-3">
      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead><tr>
            <th>#</th>
            <th>Foto</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>JK</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr></thead>
          <tbody>
            <?php $no=1; while($r=$rows->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td>
                  <?php if(!empty($r['foto'])): ?>
                    <img class="img-thumb" src="<?= e(base_url('uploads/'.$r['foto'])) ?>" alt="foto">
                  <?php else: ?>
                    <div class="img-thumb d-flex align-items-center justify-content-center bg-light text-muted">-</div>
                  <?php endif; ?>
                </td>
                <td><?= e($r['nis']) ?></td>
                <td><?= e($r['nama_lengkap']) ?></td>
                <td><?= e($r['nama_kelas'] ?? '-') ?></td>
                <td><?= e($r['jenis_kelamin']) ?></td>
                <td><span class="badge bg-<?= ($r['status']==='aktif'?'success':'secondary') ?>"><?= e($r['status']) ?></span></td>
                <td class="text-nowrap">
                  <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int)$r['id'] ?>"><i class="fa-solid fa-pen"></i></a>
                  <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data siswa?')" href="delete.php?id=<?= (int)$r['id'] ?>"><i class="fa-solid fa-trash"></i></a>
                </td>
              </tr>
            <?php endwhile; ?>
            <?php if($no===1): ?><tr><td colspan="8" class="text-center text-muted">Tidak ada data</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
