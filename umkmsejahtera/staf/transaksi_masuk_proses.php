<?php
session_start();
require_once 'koneksi.php';

if (!empty($_SESSION['keranjang_masuk'])) {
    $ket = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $id_staf = $_SESSION['id_admin'];

    // 1. Simpan ke Master Transaksi
    $conn->query("INSERT INTO transaksi_masuk (keterangan, id_staf) VALUES ('$ket', '$id_staf')");
    $id_transaksi = $conn->insert_id;

    // 2. Loop Keranjang untuk Detail & Update Stok
    foreach ($_SESSION['keranjang_masuk'] as $id_produk => $item) {
        $qty = $item['qty'];

        // Simpan Detail
        $conn->query("INSERT INTO transaksi_masuk_detail (id_transaksi, id_produk, jumlah) VALUES ('$id_transaksi', '$id_produk', '$qty')");

        // UPDATE STOK PRODUK (STOK SEKARANG + JUMLAH BARU)
        $conn->query("UPDATE produk SET stok = stok + $qty WHERE id = '$id_produk'");
    }

    // 3. Bersihkan Keranjang
    $_SESSION['keranjang_masuk'] = [];
    $_SESSION['pesan'] = "Stok berhasil diperbarui otomatis!";
}

header("Location: index.php?menu=produk");
exit();