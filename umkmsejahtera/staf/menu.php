<?php
// Ambil menu aktif dari URL untuk memberikan efek "active" pada link
$menu = isset($_GET['menu']) ? $_GET['menu'] : "";
$role = isset($_SESSION['role']) ? $_SESSION['role'] : "staf";
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm mb-4 border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center text-primary" href="index.php">
            <div class="bg-primary text-white rounded-3 p-2 me-2 d-inline-flex shadow-sm">
                <i class="fas fa-store-alt"></i>
            </div>
            <span style="letter-spacing: 1px;">UMKM SEJAHTERA</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-2">
                    <a class="nav-link px-3 <?= ($menu == "") ? 'active fw-bold text-primary' : ''; ?>" href="index.php">
                        <i class="fas fa-home me-1"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item me-2">
                    <a class="nav-link px-3 <?= ($menu == "produk" || $menu == "edit_produk") ? 'active fw-bold text-primary' : ''; ?>" href="index.php?menu=produk">
                        <i class="fas fa-box me-1"></i> Produk
                    </a>
                </li>

                <?php if ($role == 'admin'): ?>
                <li class="nav-item me-2">
                    <a class="nav-link px-3 <?= ($menu == "staf" || $menu == "edit_staf") ? 'active fw-bold text-primary' : ''; ?>" href="index.php?menu=staf">
                        <i class="fas fa-users me-1"></i> Kelola Staf
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item ms-lg-3 ps-lg-3 border-start d-none d-lg-block">
                    <div class="d-flex align-items-center">
                        <div class="text-end me-3">
                            <p class="mb-0 small fw-bold text-dark"><?= $_SESSION['nama_admin']; ?></p>
                            <p class="mb-0 small text-muted text-uppercase" style="font-size: 0.7rem;"><?= $role; ?></p>
                        </div>
                        <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Yakin ingin keluar?')">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </li>
                
                <li class="nav-item d-lg-none mt-3">
                    <a href="logout.php" class="btn btn-danger w-100 rounded-3">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .nav-link {
        color: #64748b !important;
        transition: 0.3s;
        border-radius: 10px;
    }
    .nav-link:hover {
        color: #6366f1 !important;
        background-color: #f8fafc;
    }
    .nav-link.active {
        background-color: #e0e7ff !important;
    }
</style>