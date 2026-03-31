<?php
session_start();
require_once 'koneksi.php';
$aksi = $_GET['aksi'];

if ($aksi == "tambah") {
    $id = $_POST['id_produk'];
    $qty = $_POST['jumlah'];
    
    $p = $conn->query("SELECT nama_produk FROM produk WHERE id='$id'")->fetch_assoc();
    
    // Jika produk sudah ada di list, jumlahnya ditambah
    if (isset($_SESSION['keranjang_masuk'][$id])) {
        $_SESSION['keranjang_masuk'][$id]['qty'] += $qty;
    } else {
        $_SESSION['keranjang_masuk'][$id] = ['nama' => $p['nama_produk'], 'qty' => $qty];
    }
} elseif ($aksi == "hapus") {
    unset($_SESSION['keranjang_masuk'][$_GET['id']]);
} elseif ($aksi == "kosongkan") {
    $_SESSION['keranjang_masuk'] = [];
}

header("Location: index.php?menu=transaksi_masuk");