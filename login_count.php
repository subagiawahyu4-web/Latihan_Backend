<?php
$count=(int)($_COOKIE['jumlah_buka'] ?? 0);$count++;
setcookie('jumlah_buka',(string)$count,['expires'=>time()+30*86400,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Login Count</title><body><h2>Counter Cookie</h2><p>Halaman ini dibuka <?= $count ?> kali menurut cookie browser.</p><p>Nilai cookie bisa diubah pengguna, sehingga bukan catatan login yang aman.</p><a href="dashboard.php">Dashboard</a></body></html>
