<?php
require_once 'Auth.php'; wajibLogin(); require_once 'koneksi.php';
if($_SERVER['REQUEST_METHOD']==='POST'){$nama=trim($_POST['nama']??'');$harga=filter_input(INPUT_POST,'harga',FILTER_VALIDATE_INT);if($nama!==''&&$harga!==false&&$harga!==null&&$harga>=0){$s=$pdo->prepare('INSERT INTO produk(nama,harga) VALUES(?,?)');$s->execute([$nama,$harga]);header('Location: produk_index.php');exit;}}
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Tambah Produk</title><body><h2>Tambah Produk</h2><form method="post"><input name="nama" placeholder="Nama produk" required><input type="number" name="harga" min="0" placeholder="Harga" required><button>Simpan</button></form><a href="produk_index.php">Kembali</a></body></html>
