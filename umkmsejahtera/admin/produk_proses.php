<?php
session_start();
require_once 'koneksi.php';

if (isset($_POST['tambah'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    
    // Kelola file gambar
    $foto_name = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    $foto_err  = $_FILES['foto']['error'];

    // 1. Cek apakah ada error upload
    if ($foto_err !== 0) {
        $_SESSION['pesan'] = "Gagal upload file! Kode error: $foto_err";
        header("Location: produk.php");
        exit();
    }

    // 2. Buat nama file unik agar tidak bentrok
    $ekstensi  = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
    $nama_baru = time() . "_" . rand(100, 999) . "." . $ekstensi;

    // 3. Proses pindah file ke folder gambar
    $tujuan = __DIR__ . '/gambar/' . $nama_baru; // Path absolut ke folder 'gambar'

    if (move_uploaded_file($foto_tmp, $tujuan)) {
        
        // 4. Input ke Database
        $sql = "INSERT INTO produk (nama_produk, harga, stok, foto) VALUES ('$nama', '$harga', '$stok', '$nama_baru')";
        if ($conn->query($sql)) {
            $_SESSION['pesan'] = "Berhasil! Produk <b>$nama</b> telah disimpan.";
        } else {
            $_SESSION['pesan'] = "Gagal simpan database: " . $conn->error;
        }

    } else {
        $_SESSION['pesan'] = "Gagal upload gambar. Cek izin akses folder 'gambar'!";
    }

// SALAH:
// header("Location: produk.php");

// BENAR (Arahkan ke index agar dibungkus navbar lagi):
$_SESSION['pesan'] = "Produk berhasil ditambahkan!";
header("Location: index.php?menu=produk"); 
exit();
}
?>