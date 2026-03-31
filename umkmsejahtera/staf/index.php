<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    include 'login.php';
    exit(); 
}

$menu = isset($_GET['menu']) ? $_GET['menu'] : "";
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'staf';
$nama_user = isset($_SESSION['nama_admin']) ? $_SESSION['nama_admin'] : "Admin";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - UMKM Sejahtera</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root { --primary: #6366f1; --bg-main: #f8fafc; }
        
        /* Sticky Footer Logic */
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-main); 
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Memaksa tinggi halaman minimal seukuran layar */
        }
        
        .navbar { background: #fff !important; border-bottom: 1px solid #e2e8f0; }
        .nav-link { color: #64748b !important; font-weight: 500; margin: 0 4px; border-radius: 8px; }
        .nav-link.active { color: var(--primary) !important; background: #f1f5f9; }
        
        /* Bagian ini yang bikin konten 'mendorong' footer ke bawah */
        .main-content {
            flex: 1;
        }

        footer {
            background: #fff;
            border-top: 1px solid #e2e8f0;
            padding: 20px 0;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">UMKM SEJAHTERA</a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto align-items-center">
                    <a class="nav-link <?= ($menu == "") ? 'active' : ''; ?>" href="index.php">Dashboard</a>
                    <a class="nav-link <?= ($menu == "produk") ? 'active' : ''; ?>" href="index.php?menu=produk">Produk</a>
                    <a class="nav-link <?= ($menu == "transaksi_masuk") ? 'active' : ''; ?>" href="index.php?menu=transaksi_masuk">Barang Masuk</a>

                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= (strpos($menu, 'laporan') !== false) ? 'active' : ''; ?>" 
                           href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Laporan
                        </a>
                        <ul class="dropdown-menu border-0 shadow" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="index.php?menu=laporan_pembelian">Laporan Pembelian</a></li>
                            <li><a class="dropdown-item" href="index.php?menu=laporan_penjualan">Laporan Penjualan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?menu=laporan_produk">Laporan Stok</a></li>
                        </ul>
                    </div>

                    <div class="ms-lg-3 border-start ps-lg-3 d-flex align-items-center">
                        <span class="small me-3 fw-bold text-dark"><?= $nama_user; ?></span>
                        <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5 main-content">
        <?php 
        if ($menu == "produk") { include "produk.php"; }
        else if ($menu == "edit_produk") { include "produk_edit.php"; }
        else if ($menu == "transaksi_masuk") { include "transaksi_masuk.php"; }
        else if ($menu == "laporan_pembelian") { include "laporan_pembelian.php"; }
        else if ($menu == "laporan_penjualan") { include "laporan_penjualan.php"; }
        else if ($menu == "laporan_produk") { include "laporan_produk.php"; }
        else { include "home.php"; }
        ?>
    </div>

    <footer class="text-center">
        <div class="container text-muted small">
            &copy; 2026 <strong>UMKM SEJAHTERA</strong>. Built with <i class="fas fa-heart text-danger"></i> by Ibrahim Hilal
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
</body>
</html>