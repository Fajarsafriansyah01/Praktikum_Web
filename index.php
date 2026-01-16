<?php
require_once __DIR__ . '/config/helpers.php';
if (empty($_SESSION['login'])) {
    header("Location: " . base_url("auth/login.php"));
    exit;
}
$role = $_SESSION['role'] ?? 'guru';
if ($role === 'admin') header("Location: " . base_url("admin/dashboard.php"));
else header("Location: " . base_url("guru/dashboard.php"));
exit;
