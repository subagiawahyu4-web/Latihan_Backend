<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    setcookie('persetujuan_cookie','setuju',['expires'=>time()+365*86400,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
    header('Location: consent.php'); exit;
}
$setuju=($_COOKIE['persetujuan_cookie'] ?? '')==='setuju';
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Consent</title><body><h2>Persetujuan Cookie</h2><?php if($setuju): ?><p>Terima kasih, persetujuan cookie telah disimpan.</p><?php else: ?><p>Latihan ini menggunakan cookie untuk menyimpan preferensi.</p><form method="post"><button>Setuju</button></form><?php endif; ?><a href="dashboard.php">Dashboard</a></body></html>
