<?php
require_once 'Auth.php'; wajibLogin();
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Halaman Lain</title><body><h2>Halaman Lain</h2><p>Session aktif untuk pengguna <?=htmlspecialchars($_SESSION['user']['username'])?>.</p><p>Data session dapat digunakan pada halaman lain selama session masih berlaku.</p><a href="dashboard.php">Kembali</a></body></html>
