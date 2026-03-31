<?php
// Pengaman agar tidak muncul Notice: Session already active
if (session_status() === PHP_SESSION_NONE) {
}

require_once 'koneksi.php';

// Proteksi halaman (jika dibuka langsung tanpa index.php)
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Menghitung total data untuk box dashboard
$total_produk = $conn->query("SELECT id FROM produk")->num_rows;
$total_staf   = $conn->query("SELECT id FROM staf")->num_rows;
// Misal laporan baru (bisa disesuaikan dengan tabelmu)
$total_laporan = 15; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - UMKM Sejahtera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .card-custom { border-radius: 15px; border: none; transition: 0.3s; }
        .card-custom:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">UMKM SEJAHTERA</a>
        <div class="navbar-nav ms-auto align-items-center">
            <span class="text-white me-3">Halo, <b><?= $_SESSION['nama_admin']; ?></b></span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">Selamat Datang di Panel Admin</h1>
        <p class="text-muted">Kelola data UMKM Sejahtera dengan mudah dan cepat.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-custom shadow-sm p-4 text-center">
                <h2 class="fw-bold text-success"><?= $total_produk; ?></h2>
                <p class="text-muted mb-0">Total Produk</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom shadow-sm p-4 text-center">
                <h2 class="fw-bold text-info"><?= $total_staf; ?></h2>
                <p class="text-muted mb-0">Transaksi Barang Masuk</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom shadow-sm p-4 text-center">
                <h2 class="fw-bold text-warning"><?= $total_laporan; ?></h2>
                <p class="text-muted mb-0">Laporan Baru</p>
            </div>
        </div>
    </div>
    
    <div class="mt-5 text-center">
        <a href="produk.php" class="btn btn-primary px-4 py-2 shadow">Mulai Kelola Produk</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>