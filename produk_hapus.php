<?php
require_once 'Auth.php'; wajibLogin(); require_once 'koneksi.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if($id){$s=$pdo->prepare('DELETE FROM produk WHERE id=?');$s->execute([$id]);}header('Location: produk_index.php');exit;
