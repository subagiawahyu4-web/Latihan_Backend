<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $nama=trim($_POST['nama'] ?? '');
    if ($nama!=='') setcookie('nama_pengunjung', substr($nama,0,40), ['expires'=>time()+30*86400,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
    header('Location: sapaan.php'); exit;
}
$nama=$_COOKIE['nama_pengunjung'] ?? '';
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Sapaan</title><body><h2>Sapaan Pengunjung</h2><?php if($nama): ?><p>Selamat datang kembali, <?=htmlspecialchars($nama,ENT_QUOTES,'UTF-8')?>!</p><?php else: ?><p>Halo, pengunjung baru.</p><?php endif; ?><form method="post"><input name="nama" maxlength="40" placeholder="Nama Anda" required><button>Simpan nama</button></form><a href="dashboard.php">Dashboard</a></body></html>
