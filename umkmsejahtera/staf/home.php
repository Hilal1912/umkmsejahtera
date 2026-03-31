<?php
// Tidak perlu session_start() karena sudah ada di index.php
require_once 'koneksi.php';

// Ambil jumlah data dari database untuk statistik
$query_produk = $conn->query("SELECT id FROM produk");
$total_produk = $query_produk->num_rows;

$query_staf   = $conn->query("SELECT id FROM staf");
$total_staf   = $query_staf->num_rows;
?>
<?php
require_once 'koneksi.php';
// Query data singkat
$count_produk = $conn->query("SELECT id FROM produk")->num_rows;
$count_staf   = $conn->query("SELECT id FROM staf")->num_rows;
?>

<div class="row mb-5 mt-3">
    <div class="col-md-12">
        <h2 class="fw-bold mb-1">Ringkasan Bisnis 📊</h2>
        <p class="text-muted small">Selamat datang kembali, <?= $_SESSION['nama_admin']; ?>. Berikut performa tokomu hari ini.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="rounded-3 p-3 bg-indigo-soft text-primary" style="background-color: #e0e7ff;">
                    <i class="fas fa-box fa-lg"></i>
                </div>
                <span class="badge bg-success-soft text-success px-2 py-1" style="background-color: #dcfce7;">+5% ↑</span>
            </div>
            <h6 class="text-muted mb-1 fw-medium">Inventory Produk</h6>
            <h3 class="fw-bold mb-0"><?= $count_produk; ?> Items</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="rounded-3 p-3 text-success" style="background-color: #dcfce7;">
                    <i class="fas fa-user-tie fa-lg"></i>
                </div>
            </div>
            <h6 class="text-muted mb-1 fw-medium">Total Staf Aktif</h6>
            <h3 class="fw-bold mb-0"><?= $count_staf; ?> Anggota</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="rounded-3 p-3 text-warning" style="background-color: #fef9c3;">
                    <i class="fas fa-file-invoice fa-lg"></i>
                </div>
            </div>
            <h6 class="text-muted mb-1 fw-medium">Laporan Masuk</h6>
            <h3 class="fw-bold mb-0">24 Berkas</h3>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-8">
        <div class="card p-4 border-0">
            <h5 class="fw-bold mb-3">Log Aktivitas Terbaru</h5>
            <div class="d-flex align-items-center mb-3">
                <div class="p-2 rounded-circle bg-light me-3"></div>
                <p class="mb-0 small">Admin menambahkan produk baru <strong>"Kopi Arabika"</strong></p>
                <span class="ms-auto text-muted small">2m ago</span>
            </div>
            <div class="d-flex align-items-center">
                <div class="p-2 rounded-circle bg-light me-3"></div>
                <p class="mb-0 small">Update stok pada item <strong>"Gula Aren"</strong></p>
                <span class="ms-auto text-muted small">1h ago</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-dark text-white p-4 h-100 shadow-lg">
            <h5 class="fw-bold mb-3">Informasi Sistem</h5>
            <p class="small opacity-75">Database: MariaDB 10.4</p>
            <p class="small opacity-75">PHP Version: 8.2.0</p>
            <p class="small opacity-75">Server: Localhost</p>
            <hr class="opacity-25">
            <a href="index.php?menu=produk" class="btn btn-primary w-100 btn-sm py-2 mt-2">Cek Inventori</a>
        </div>
    </div>
</div>