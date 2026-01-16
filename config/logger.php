<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function log_activity($aksi, $tabel, $ref_id = null, $detail = null) {
    global $conn;
    $user_id = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;

    try {
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, aksi, tabel, ref_id, detail, ip_address, user_agent, created_at) VALUES (?,?,?,?,?,?,?,NOW())");
        $stmt->bind_param("ississs", $user_id, $aksi, $tabel, $ref_id, $detail, $ip, $ua);
        $stmt->execute();
    } catch (Exception $e) {
        // abaikan jika tabel belum ada / error
    }
}
