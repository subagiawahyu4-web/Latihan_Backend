<?php
require_once 'Auth.php'; wajibLogin(); require_once 'koneksi.php';
$rows=$pdo->query('SELECT * FROM produk ORDER BY id DESC')->fetchAll();
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Data Produk</title><body><h2>Daftar Produk</h2><a href="produk_tambah.php">Tambah produk</a><table border="1" cellpadding="8"><tr><th>Nama</th><th>Harga</th><th>Aksi</th></tr><?php foreach($rows as $r): ?><tr><td><?=htmlspecialchars($r['nama'])?></td><td>Rp <?=number_format($r['harga'],0,',','.')?></td><td><a href="produk_edit.php?id=<?=$r['id']?>">Edit</a> | <a href="produk_hapus.php?id=<?=$r['id']?>" onclick="return confirm('Hapus produk?')">Hapus</a></td></tr><?php endforeach; ?></table><a href="dashboard.php">Dashboard</a></body></html>
