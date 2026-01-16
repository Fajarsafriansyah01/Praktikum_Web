<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
require_role('admin');

$id=(int)($_GET['id'] ?? 0);

// cegah hapus admin default
$stmt=$conn->prepare("SELECT username FROM users WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$r=$stmt->get_result()->fetch_assoc();
if($r && $r['username']==='admin'){
    set_flash('warning','User admin default tidak boleh dihapus.');
    header("Location: index.php"); exit;
}

$stmt2=$conn->prepare("DELETE FROM users WHERE id=?");
$stmt2->bind_param("i",$id);
$stmt2->execute();

set_flash('success','User berhasil dihapus.');
header("Location: index.php");
exit;
