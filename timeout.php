<?php
require_once 'Auth.php';
$limit = 120; // 2 menit tidak aktif
if (!empty($_SESSION['last_activity']) && time()-$_SESSION['last_activity'] > $limit) {
    $_SESSION = []; session_destroy(); header('Location: login.php?expired=1'); exit;
}
wajibLogin();
$_SESSION['last_activity'] = time();
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Timeout</title><body><h2>Session Timeout</h2><p>Session aktif. Batas tidak aktif adalah 2 menit.</p><a href="timeout.php">Perbarui aktivitas</a> | <a href="dashboard.php">Dashboard</a></body></html>
