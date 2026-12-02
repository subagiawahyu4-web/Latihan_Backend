<?php
require_once 'Auth.php'; wajibLogin();
$_SESSION['counter'] = ($_SESSION['counter'] ?? 0) + 1;
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Counter Session</title><body><h2>Counter Session</h2><p>Halaman dibuka <?= (int)$_SESSION['counter'] ?> kali pada session ini.</p><a href="counter.php">Tambah hitungan</a> | <a href="dashboard.php">Dashboard</a></body></html>
