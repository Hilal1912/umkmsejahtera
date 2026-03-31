<?php
// 1. WAJIB nyalakan session agar pesan notifikasi tersimpan
session_start();
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    // Ambil dan bersihkan ID agar aman dari hacker
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 2. Ambil nama file foto dari database sebelum datanya dihapus
    $ambil = $conn->query("SELECT foto FROM produk WHERE id = '$id'");
    
    // Cek dulu apakah datanya memang ada
    if ($ambil->num_rows > 0) {
        $data = $ambil->fetch_assoc();
        $foto = $data['foto'];

        // 3. Hapus file fisik di folder gambar jika ada dan bukan kosong
        if (!empty($foto) && file_exists("gambar/$foto")) {
            unlink("gambar/$foto");
        }

        // 4. Hapus data dari database
        if ($conn->query("DELETE FROM produk WHERE id = '$id'")) {
            $_SESSION['pesan'] = "Produk berhasil dihapus!";
        } else {
            $_SESSION['pesan'] = "Gagal menghapus data dari database.";
        }
    } else {
        $_SESSION['pesan'] = "Data tidak ditemukan.";
    }
}

// 5. REDIRECT ke index.php agar Header/Navbar tetap muncul
header("Location: index.php?menu=produk");
exit();
?>