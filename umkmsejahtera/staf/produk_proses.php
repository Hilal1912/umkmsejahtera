<?php
session_start();
require_once 'koneksi.php';

if (isset($_POST['tambah'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    
    $foto_nama = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    $foto_error = $_FILES['foto']['error'];

    // 1. Cek apakah ada error saat upload dari browser ke server
    if ($foto_error !== 0) {
        die("Error Upload: Kode " . $foto_error . ". Mungkin file terlalu besar?");
    }

    $nama_file_baru = time() . "_" . $foto_nama;
    $target_folder = "../admin/gambar/";

    // 2. Pastikan folder gambar ada
    if (!is_dir($target_folder)) {
        mkdir($target_folder, 0777, true);
    }

    // 3. Pindahkan file
    if (move_uploaded_file($foto_tmp, $target_folder . $nama_file_baru)) {
        // HANYA JIKA BERHASIL PINDAH, SIMPAN KE DB
        $sql = "INSERT INTO produk (nama_produk, harga, foto, stok) VALUES ('$nama', '$harga', '$nama_file_baru', 0)";
        if ($conn->query($sql)) {
            $_SESSION['pesan'] = "Produk Berhasil Ditambahkan!";
        } else {
            $_SESSION['pesan'] = "Database Error: " . $conn->error;
        }
    } else {
        // Pesan ini muncul jika Permission Ubuntu bermasalah
        $_SESSION['pesan'] = "Gagal memindahkan file! Cek Permission folder 'gambar'.";
    }

    header("Location: index.php?menu=produk");
    exit();
}