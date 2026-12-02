<?php
require_once 'koneksi.php';
$cek = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$cek->execute(['admin']);
if (!$cek->fetch()) {
    $hash = password_hash('Admin123!', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, password, nama) VALUES (?, ?, ?)');
    $stmt->execute(['admin', $hash, 'Administrator']);
    echo 'Akun demo berhasil dibuat. Username: admin';
} else {
    echo 'Akun admin sudah tersedia.';
}
