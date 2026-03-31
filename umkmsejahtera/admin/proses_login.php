<?php
session_start();
require_once 'koneksi.php';

if (isset($_POST['username']) && isset($_POST['password'])) {
    
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $captcha_input = $_POST['captcha']; // Ambil input captcha dari user

    // 1. CEK CAPTCHA (Pastikan sama dengan yang digenerate sistem)
    // Biasanya kode captcha disimpan di $_SESSION['code'] atau $_SESSION['captcha']
    if ($captcha_input !== $_SESSION['captcha_code']) { 
        $_SESSION['error_login'] = "Kode Captcha salah!";
        header("Location: login.php");
        exit();
    }

    // 2. CARI USER
    $query = $conn->query("SELECT * FROM staf WHERE username = '$username'");

    if ($query->num_rows > 0) {
        $data = $query->fetch_assoc();

        // 3. VERIFIKASI PASSWORD
        if (password_verify($password, $data['password'])) {
            
            // LOGIN BERHASIL
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['id_admin']        = $data['id'];
            $_SESSION['nama_admin']      = $data['nama_lengkap'];
            $_SESSION['role']            = $data['role']; // Simpan role ke session

            header("Location: index.php");
            exit();

        } else {
            $_SESSION['error_login'] = "Password salah!";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['error_login'] = "Username tidak ditemukan!";
        header("Location: login.php");
        exit();
    }
}