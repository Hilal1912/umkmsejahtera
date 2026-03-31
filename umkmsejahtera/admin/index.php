<?php
session_start();
require_once 'koneksi.php';

// 1. CEK LOGIN
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Jika belum login, tampilkan login.php lalu STOP (exit)
    include 'login.php';
    exit(); 
}

// 2. AMBIL MENU DARI URL
$menu = isset($_GET['menu']) ? $_GET['menu'] : "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin UMKM Sejahtera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;700&display=swap" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

    :root {
        --bg-main: #f8fafc; /* Slate 50 */
        --text-dark: #1e293b; /* Slate 800 */
        --primary: #6366f1; /* Indigo 500 */
        --card-bg: #ffffff;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-main);
        color: var(--text-dark);
        letter-spacing: -0.01em;
    }

    .navbar {
        background-color: var(--card-bg) !important;
        border-bottom: 1px solid #e2e8f0;
        padding: 1rem 0;
    }

    .navbar-brand {
        color: var(--text-dark) !important;
        letter-spacing: 1px;
    }

    .nav-link {
        color: #64748b !important;
        font-weight: 500;
        transition: 0.3s;
    }

    .nav-link.active {
        color: var(--primary) !important;
    }

    .card {
        background: var(--card-bg);
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background-color: var(--primary);
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
    }

    /* Tabel Estetik */
    .table thead th {
        background-color: #f8fafc;
        border-bottom: 2px solid #f1f5f9;
        color: #64748b;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
    }
</style>
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">UMKM SEJAHTERA</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link <?= ($menu == "") ? 'active fw-bold' : ''; ?>" href="index.php">Dashboard</a>
                <a class="nav-link <?= ($menu == "produk") ? 'active' : ''; ?>" href="index.php?menu=produk">Produk</a>
                <a class="nav-link <?= ($menu == "staf") ? 'active' : ''; ?>" href="index.php?menu=staf">Staf</a>
                <a href="logout.php" class="btn btn-danger btn-sm ms-3">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <?php 
        // Di dalam bagian konten (index.php)
if ($menu == "produk") {
    include "produk.php";
} else if ($menu == "staf") {
    include "staf.php";
} else if ($menu == "edit_staf") {
    include "staf_edit.php";
} else if ($menu == "edit_produk") {
    include "produk_edit.php";
} else {
    include "home.php"; 
}
        ?>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>