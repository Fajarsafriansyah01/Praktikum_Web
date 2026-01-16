<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $username=trim($_POST['username'] ?? '');
  $password=$_POST['password'] ?? '';
  $nama=trim($_POST['nama_lengkap'] ?? '');
  $role=$_POST['role'] ?? 'guru';
  $nip=trim($_POST['nip'] ?? '');
  $email=trim($_POST['email'] ?? '');

  if($username==='' || $password==='' || $nama===''){ set_flash('danger','Username, Password, Nama wajib diisi.'); header("Location: create.php"); exit; }

  $hash=password_hash($password, PASSWORD_DEFAULT);

  $stmt=$conn->prepare("INSERT INTO users (username,password,nama_lengkap,nip,email,role,created_at,updated_at) VALUES (?,?,?,?,?,?,NOW(),NOW())");
  $stmt->bind_param("ssssss", $username,$hash,$nama,$nip,$email,$role);
  $stmt->execute();

  set_flash('success','User berhasil ditambahkan.');
  header("Location: index.php"); exit;
}
?>
<?php include __DIR__ . '/../../includes/header.php'; ?>
<div class="app">
<?php include __DIR__ . '/../../includes/sidebar.php'; ?>
<main class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Tambah User</h3>
    <a class="btn btn-outline-dark" href="index.php">Kembali</a>
  </div>
  <?php flash(); ?>
  <div class="card p-3">
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Username *</label><input class="form-control" name="username" required></div>
        <div class="col-md-4"><label class="form-label">Password *</label><input type="password" class="form-control" name="password" required></div>
        <div class="col-md-4"><label class="form-label">Role</label>
          <select class="form-select" name="role"><option value="admin">admin</option><option value="guru" selected>guru</option></select>
        </div>
        <div class="col-md-6"><label class="form-label">Nama Lengkap *</label><input class="form-control" name="nama_lengkap" required></div>
        <div class="col-md-3"><label class="form-label">NIP</label><input class="form-control" name="nip"></div>
        <div class="col-md-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email"></div>
      </div>
      <button class="btn btn-dark mt-3">Simpan</button>
    </form>
  </div>
</main>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
