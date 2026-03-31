<?php
// Konfigurasi Database
$host = "localhost";
$user = "root";     // Default XAMPP
$pass = "";         // Default XAMPP (kosong)
$db   = "umkmsejahtera"; // Nama database yang kamu buat tadi

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    // Jika gagal, hentikan program dan tampilkan pesan error
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

// Set charset ke utf8 agar karakter khusus terbaca dengan baik
$conn->set_charset("utf8");

// Opsional: Jika ingin mengetes koneksi, hapus komentar baris di bawah
// echo "Koneksi Berhasil!"; 
?>