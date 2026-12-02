<?php
require_once 'Auth.php'; wajibLogin(); require_once 'koneksi.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);$s=$pdo->prepare('SELECT * FROM produk WHERE id=?');$s->execute([$id]);$r=$s->fetch();if(!$r)exit('Produk tidak ditemukan.');
if($_SERVER['REQUEST_METHOD']==='POST'){$nama=trim($_POST['nama']??'');$harga=filter_input(INPUT_POST,'harga',FILTER_VALIDATE_INT);if($nama!==''&&$harga!==false&&$harga!==null&&$harga>=0){$u=$pdo->prepare('UPDATE produk SET nama=?,harga=? WHERE id=?');$u->execute([$nama,$harga,$id]);header('Location: produk_index.php');exit;}}
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Edit Produk</title><body><h2>Edit Produk</h2><form method="post"><input name="nama" value="<?=htmlspecialchars($r['nama'])?>" required><input type="number" name="harga" value="<?=$r['harga']?>" min="0" required><button>Perbarui</button></form><a href="produk_index.php">Kembali</a></body></html>
