<?php
require_once 'Auth.php'; wajibLogin();
$produk = ['Buku'=>25000, 'Pulpen'=>5000, 'Tas'=>85000];
$_SESSION['cart'] = $_SESSION['cart'] ?? [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (isset($_POST['clear'])) $_SESSION['cart'] = [];
    else {
        $nama = $_POST['produk'] ?? ''; $jumlah = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT);
        if (isset($produk[$nama]) && $jumlah && $jumlah > 0 && $jumlah <= 20)
            $_SESSION['cart'][$nama] = ($_SESSION['cart'][$nama] ?? 0) + $jumlah;
    }
    header('Location: cart.php'); exit;
}
$total=0;
?><!doctype html><html lang="id"><meta charset="utf-8"><title>Cart</title><body><h2>Keranjang Session</h2><form method="post"><select name="produk"><option>Buku</option><option>Pulpen</option><option>Tas</option></select><input type="number" name="jumlah" min="1" value="1"><button>Tambah</button></form><ul><?php foreach($_SESSION['cart'] as $n=>$j): $sub=$produk[$n]*$j; $total+=$sub; ?><li><?=htmlspecialchars($n)?> x <?=$j?> = Rp <?=number_format($sub,0,',','.')?></li><?php endforeach; ?></ul><p>Total Rp <?=number_format($total,0,',','.')?></p><form method="post"><button name="clear" value="1">Kosongkan</button></form><a href="dashboard.php">Dashboard</a></body></html>
