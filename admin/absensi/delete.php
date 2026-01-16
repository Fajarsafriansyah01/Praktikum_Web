<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$id=(int)($_GET['id'] ?? 0);
$stmt=$conn->prepare("SELECT bukti_izin FROM absensi WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r=$stmt->get_result()->fetch_assoc();

$stmt2=$conn->prepare("DELETE FROM absensi WHERE id=?");
$stmt2->bind_param("i",$id);
$stmt2->execute();

if($r && !empty($r['bukti_izin'])){
  $p=__DIR__ . '/../../uploads/izin/'.$r['bukti_izin'];
  if(file_exists($p)) @unlink($p);
}

set_flash('success','Absensi berhasil dihapus.');
header("Location: index.php");
exit;
