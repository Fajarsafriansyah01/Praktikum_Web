<?php
require_once __DIR__ . '/../config/helpers.php';

if (!empty($_SESSION['login'])) {
    header("Location: /manajemen_siswa/index.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Manajemen Siswa</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/manajemen_siswa/assets/css/app.css" rel="stylesheet">
</head>

<body class="d-flex align-items-center bg-light" style="min-height:100vh;">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm p-4">
        <h4 class="mb-1">Login</h4>
        

        <?php flash(); ?>

        <!-- ✅ PASTI ADA: process_login.php -->
        <form method="POST" action="/manajemen_siswa/auth/process_login.php">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required autofocus>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-dark w-100">Masuk</button>
        </form>

      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
