<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$id=(int)($_GET['id'] ?? 0);
$stmt=$conn->prepare("DELETE FROM mata_pelajaran WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

set_flash('success','Mata pelajaran berhasil dihapus.');
header("Location: index.php");
exit;
