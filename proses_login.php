<?php
require_once 'Auth.php';
require_once 'koneksi.php';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = $pdo->prepare('SELECT id, username, password, nama FROM users WHERE username = ?');
$stmt->execute([$username]);
$user = $stmt->fetch();
if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id'=>$user['id'], 'username'=>$user['username'], 'nama'=>$user['nama']];
    $_SESSION['last_activity'] = time();
    header('Location: dashboard.php'); exit;
}
header('Location: login.php?gagal=1'); exit;
