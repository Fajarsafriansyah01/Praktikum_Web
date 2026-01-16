<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

$id=(int)($_GET['id'] ?? 0);
$stmt=$conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r=$stmt->get_result()->fetch_assoc();
if(!$r){ set_flash('danger','Data tidak ditemukan.'); header("Location: index.php"); exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $username=trim($_POST['username'] ?? '');
  $nama=trim($_POST['nama_lengkap'] ?? '');
  $role=$_POST['role'] ?? 'guru';
  $nip=trim($_POST['nip'] ?? '');
  $email=trim($_POST['email'] ?? '');
  $password=$_POST['password'] ?? '';

  if($username==='' || $nama===''){ set_flash('danger','Username & Nama wajib diisi.'); header("Location: edit.php?id=".$id); exit; }

  if($password!==''){
    $hash=password_hash($password, PASSWORD_DEFAULT);
    $stmt2=$conn->prepare("UPDATE users SET username=?, nama_lengkap=?, role=?, nip=?, email=?, password=?, updated_at=NOW() WHERE id=?");
    $stmt2->bind_param("ssssssi",$username,$nama,$role,$nip,$email,$hash,$id);
  } else {
    $stmt2=$conn->prepare("UPDATE users SET username=?, nama_lengkap=?, role=?, nip=?, email=?, updated_at=NOW() WHERE id=?");
    $stmt2->bind_param("sssssi",$username,$nama,$role,$nip,$email,$id);
  }
  $stmt2->execute();

  set_flash('success','User berhasil diperbarui.');
  header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Edit User</h3>
    <a class="btn btn-outline-dark" href="index.php">Kembali</a>
  </div>
  <?php flash(); ?>
  <div class="card p-3">
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Username *</label><input class="form-control" name="username" value="<?= e($r['username']) ?>" required></div>
        <div class="col-md-4"><label class="form-label">Password Baru (opsional)</label><input type="password" class="form-control" name="password"></div>
        <div class="col-md-4"><label class="form-label">Role</label>
          <select class="form-select" name="role">
            <option value="admin" <?= ($r['role']==='admin'?'selected':'') ?>>admin</option>
            <option value="guru" <?= ($r['role']==='guru'?'selected':'') ?>>guru</option>
          </select>
        </div>
        <div class="col-md-6"><label class="form-label">Nama Lengkap *</label><input class="form-control" name="nama_lengkap" value="<?= e($r['nama_lengkap']) ?>" required></div>
        <div class="col-md-3"><label class="form-label">NIP</label><input class="form-control" name="nip" value="<?= e($r['nip']) ?>"></div>
        <div class="col-md-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?= e($r['email']) ?>"></div>
      </div>
      <button class="btn btn-dark mt-3">Simpan</button>
    </form>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
