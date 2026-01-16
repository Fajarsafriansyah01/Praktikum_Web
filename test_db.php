<?php
require_once __DIR__ . '/config/db.php';

echo "DB CONNECT OK<br>";
$r = $conn->query("SELECT DATABASE() AS db");
echo "DB = " . $r->fetch_assoc()['db'] . "<br>";

$r2 = $conn->query("SELECT COUNT(*) AS total FROM users");
echo "users total = " . $r2->fetch_assoc()['total'] . "<br>";

$r3 = $conn->query("SELECT id, username, role, LEFT(password,4) AS pref, LENGTH(password) AS len FROM users WHERE username='admin' LIMIT 1");
$admin = $r3->fetch_assoc();
echo "<pre>";
var_dump($admin);
echo "</pre>";
