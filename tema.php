<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $tema = $_POST['tema'] ?? 'terang';
    if (!in_array($tema, ['terang','gelap'], true)) $tema='terang';
    setcookie('tema', $tema, ['expires'=>time()+30*86400,'path'=>'/','httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
    header('Location: tema.php'); exit;
}
$tema=$_COOKIE['tema'] ?? 'terang';
$bg=$tema==='gelap'?'#202b30':'#ffffff';$fg=$tema==='gelap'?'#ffffff':'#222222';
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Tema</title><body style="background:<?=$bg?>;color:<?=$fg?>;font:16px Arial;padding:25px"><h2>Preferensi Tema</h2><p>Tema tersimpan: <?=htmlspecialchars($tema)?></p><form method="post"><select name="tema"><option value="terang">Terang</option><option value="gelap">Gelap</option></select><button>Simpan</button></form><a href="dashboard.php">Dashboard</a></body></html>
