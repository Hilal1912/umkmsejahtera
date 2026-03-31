<?php
session_start();
require_once 'koneksi.php';

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $role = $_POST['role'];
    // Enkripsi Password (Penting!)
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO staf (nama_lengkap, username, password, role) 
            VALUES ('$nama', '$user', '$pass', '$role')";

    if ($conn->query($sql)) {
        $_SESSION['pesan'] = "Anggota <b>$nama</b> berhasil didaftarkan!";
    } else {
        $_SESSION['pesan'] = "Gagal menambah data staf.";
    }
    header("Location: index.php?menu=staf");
    exit();
}