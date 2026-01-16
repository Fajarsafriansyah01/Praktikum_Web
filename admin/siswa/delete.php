<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// ambil foto dulu
$stmt = $conn->prepare("SELECT foto FROM siswa WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

// hapus data
$stmt2 = $conn->prepare("DELETE FROM siswa WHERE id=?");
$stmt2->bind_param("i", $id);
$stmt2->execute();

// hapus file foto
if ($r && !empty($r['foto'])) {
    $p = __DIR__ . '/../../uploads/' . $r['foto'];
    if (file_exists($p)) @unlink($p);
}

set_flash('success','Data siswa berhasil dihapus.');
header("Location: index.php");
exit;
