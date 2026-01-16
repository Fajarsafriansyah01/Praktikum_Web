<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

$APP = '/manajemen_siswa';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: {$APP}/auth/login.php");
    exit;
}

csrf_check();

$username = trim($_POST['username'] ?? '');
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    set_flash('danger', 'Username & password wajib diisi.');
    header("Location: {$APP}/auth/login.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, username, password, nama_lengkap, role FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$user || !password_verify($password, $user['password'])) {
    set_flash('danger', 'Login gagal. Cek username/password.');
    header("Location: {$APP}/auth/login.php");
    exit;
}

session_regenerate_id(true);
$_SESSION['login']    = true;
$_SESSION['user_id']  = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['nama']     = $user['nama_lengkap'];
$_SESSION['role']     = $user['role'];

header("Location: {$APP}/index.php");
exit;
