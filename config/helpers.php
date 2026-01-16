<?php
// ===============================
// SESSION
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===============================
// LOAD CONFIG (WAJIB)
// ===============================
require_once __DIR__ . '/config.php'; // file yang berisi DB_HOST & BASE_URL

// ===============================
// BASE URL (FIXED)
// ===============================
function base_url($path = '')
{
    // BASE_URL WAJIB terdefinisi di config.php
    $base = rtrim(BASE_URL, '/');
    return $base . '/' . ltrim($path, '/');
}

// ===============================
// ESCAPE OUTPUT
// ===============================
function e($str)
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// ===============================
// FLASH MESSAGE
// ===============================
function set_flash($type, $msg)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'msg'  => $msg
    ];
}

function flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);

        $type = e($f['type']);
        $msg  = e($f['msg']);

        echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                {$msg}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
    }
}

// ===============================
// CSRF
// ===============================
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check()
{
    $token = $_POST['csrf_token'] ?? '';
    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(419);
        die('CSRF token tidak valid.');
    }
}

// ===============================
// AUTH GUARD
// ===============================
function require_login()
{
    if (empty($_SESSION['login'])) {
        header("Location: " . base_url('auth/login.php'));
        exit;
    }
}

function require_role($role)
{
    require_login();
    if (($_SESSION['role'] ?? '') !== $role) {
        set_flash('warning', 'Akses ditolak.');
        header("Location: " . base_url('index.php'));
        exit;
    }
}

// ===============================
// CURRENT USER
// ===============================
function current_user()
{
    return [
        'id'       => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'nama'     => $_SESSION['nama'] ?? null,
        'role'     => $_SESSION['role'] ?? null,
    ];
}

function activity_log($aksi, $tabel = null, $ref_id = null, $deskripsi = null) {
    global $conn;

    $user_id = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;

    $stmt = $conn->prepare("
        INSERT INTO activity_logs
        (user_id, aksi, tabel, ref_id, deskripsi, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ississs",
        $user_id,
        $aksi,
        $tabel,
        $ref_id,
        $deskripsi,
        $ip,
        $ua
    );
    $stmt->execute();
}

