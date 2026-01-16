<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_login();

$id=(int)($_GET['id'] ?? 0);
$stmt=$conn->prepare("SELECT siswa_id FROM poin_pelanggaran WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r=$stmt->get_result()->fetch_assoc();

$stmt2=$conn->prepare("DELETE FROM poin_pelanggaran WHERE id=?");
$stmt2->bind_param("i",$id);
$stmt2->execute();

if($r){
  $sid=(int)$r['siswa_id'];
  $conn->query("UPDATE siswa SET total_poin_pelanggaran = (SELECT IFNULL(SUM(poin),0) FROM poin_pelanggaran WHERE siswa_id={$sid}) WHERE id={$sid}");
}

set_flash('success','Pelanggaran berhasil dihapus.');
header("Location: index.php");
exit;
