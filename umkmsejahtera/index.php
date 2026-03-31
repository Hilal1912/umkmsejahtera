<?php
// 1. HUBUNGKAN KE DATABASE
// Asumsi: file koneksi ada di dalam folder admin
require_once 'admin/koneksi.php';

// 2. AMBIL DATA PRODUK ASLI
$query_produk = $conn->query("SELECT * FROM produk ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Sejahtera | Belanja Mudah & Nyaman</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root { --shopee-orange: #ee4d2d; --bg-gray: #f5f5f5; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-gray); padding-bottom: 60px; }

        /* HEADER */
        .main-header {
            background: linear-gradient(-180deg, #f53d2d, #f63);
            padding: 10px 0;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .search-box { background: white; border-radius: 2px; padding: 3px; display: flex; }
        .search-box input { border: none; width: 100%; padding: 8px 15px; outline: none; }
        .search-box button { background-color: var(--shopee-orange); color: white; border: none; padding: 0 20px; border-radius: 2px; }

        /* BANNER */
        .hero-banner { border-radius: 4px; overflow: hidden; margin-top: 15px; background: #fff; }

        /* CATEGORY */
        .category-item { text-align: center; background: white; border: 0.5px solid #f0f0f0; padding: 15px 5px; transition: 0.2s; text-decoration: none; color: #333; display: block; height: 100%; }
        .category-item:hover { box-shadow: 0 0 10px rgba(0,0,0,0.1); color: var(--shopee-orange); z-index: 1; }
        .category-icon { width: 45px; height: 45px; object-fit: contain; margin-bottom: 8px; }

        /* PRODUCT CARD */
        .product-card { background: white; border-radius: 2px; transition: 0.2s; border: 1px solid transparent; text-decoration: none; color: #333; display: block; }
        .product-card:hover { border-color: var(--shopee-orange); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .product-img { aspect-ratio: 1/1; object-fit: cover; width: 100%; background-color: #f9f9f9; }
        .product-info { padding: 10px; }
        .price { color: var(--shopee-orange); font-weight: 600; font-size: 1.1rem; }

        /* MOBILE BOTTOM NAV */
        @media (max-width: 768px) {
            .bottom-nav { position: fixed; bottom: 0; width: 100%; background: white; display: flex; justify-content: space-around; padding: 10px 0; border-top: 1px solid #ddd; z-index: 1000; }
            .category-text { font-size: 0.7rem; }
        }
    </style>
</head>
<body>

    <div class="d-none d-md-block py-1" style="background: rgba(0,0,0,0.1); position: absolute; width: 100%; top: 0; z-index: 1001;">
        <div class="container text-white small d-flex justify-content-between" style="font-size: 12px;">
            <div>Seller Centre | Download | Ikuti kami</div>
            <div><i class="fas fa-bell"></i> Notifikasi | Bantuan | <i class="fas fa-user-circle"></i> Login</div>
        </div>
    </div>

    <header class="main-header shadow-sm pt-md-4">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-6 col-md-2">
                    <a href="index.php" class="text-white text-decoration-none fw-bold fs-4">
                        <i class="fas fa-store me-2"></i>UMKM
                    </a>
                </div>
                <div class="col-12 col-md-8 order-3 order-md-2">
                    <form action="search.php" method="GET" class="search-box shadow-sm">
                        <input type="text" name="keyword" placeholder="Cari produk impianmu di sini...">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="col-6 col-md-2 order-2 order-md-3 text-end">
                    <a href="keranjang.php" class="text-white position-relative">
                        <i class="fas fa-shopping-cart fs-4"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-white text-danger" style="font-size: 9px;">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        
        <div class="row mt-3 g-2">
            <div class="col-md-8">
                <div class="hero-banner shadow-sm">
                    <img src="https://via.placeholder.com/800x400/ee4d2d/FFFFFF?text=Promo+UMKM+Sejahtera" class="w-100">
                </div>
            </div>
            <div class="col-md-4 d-none d-md-block">
                <img src="https://via.placeholder.com/400x195/FF9800/FFFFFF?text=Flash+Sale" class="w-100 mb-2 rounded shadow-sm">
                <img src="https://via.placeholder.com/400x195/2196F3/FFFFFF?text=Gratis+Ongkir" class="w-100 rounded shadow-sm">
            </div>
        </div>

        <div class="mt-4 bg-white rounded shadow-sm overflow-hidden">
            <div class="p-3 border-bottom text-muted fw-bold small">KATEGORI</div>
            <div class="row g-0 row-cols-2 row-cols-md-3 row-cols-lg-6">
                <div class="col border-end border-bottom"><a href="#" class="category-item"><img src="https://cdn-icons-png.flaticon.com/512/3659/3659899.png" class="category-icon"><span class="category-text">Elektronik</span></a></div>
                <div class="col border-end border-bottom"><a href="#" class="category-item"><img src="https://cdn-icons-png.flaticon.com/512/3067/3067451.png" class="category-icon"><span class="category-text">Fashion</span></a></div>
                <div class="col border-end border-bottom"><a href="#" class="category-item"><img src="https://cdn-icons-png.flaticon.com/512/3050/3050212.png" class="category-icon"><span class="category-text">Makanan</span></a></div>
                <div class="col border-end border-bottom"><a href="#" class="category-item"><img src="https://cdn-icons-png.flaticon.com/512/2331/2331966.png" class="category-icon"><span class="category-text">Hobi</span></a></div>
                <div class="col border-end border-bottom"><a href="#" class="category-item"><img src="https://cdn-icons-png.flaticon.com/512/2872/2872620.png" class="category-icon"><span class="category-text">Kecantikan</span></a></div>
                <div class="col border-bottom"><a href="#" class="category-item"><img src="https://cdn-icons-png.flaticon.com/512/1162/1162456.png" class="category-icon"><span class="category-text">Lainnya</span></a></div>
            </div>
        </div>

        <h6 class="mt-4 fw-bold text-muted border-bottom border-3 border-danger d-inline-block pb-2 px-2">REKOMENDASI UNTUKMU</h6>
        
        <div class="row g-2 g-md-3 row-cols-2 row-cols-md-3 row-cols-lg-6 mt-1">
            <?php if($query_produk->num_rows > 0): ?>
                <?php while($row = $query_produk->fetch_assoc()): ?>
                <div class="col">
                    <a href="detail_produk.php?id=<?= $row['id']; ?>" class="product-card shadow-sm h-100">
                        <?php 
                        // Logika Cek Foto
                        $path_foto = "admin/gambar/" . $row['foto'];
                        if(!empty($row['foto']) && file_exists($path_foto)){
                            $img_src = $path_foto;
                        } else {
                            $img_src = "https://via.placeholder.com/300x300?text=No+Image";
                        }
                        ?>
                        <img src="<?= $img_src; ?>" class="product-img" alt="<?= $row['nama_produk']; ?>">
                        
                        <div class="product-info">
                            <div class="text-truncate small mb-1"><?= $row['nama_produk']; ?></div>
                            <div class="price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
                            <div class="mt-2 d-flex justify-content-between align-items-center" style="font-size: 10px;">
                                <span class="text-muted">Kota Cirebon</span>
                                <span class="text-muted">Stok: <?= $row['stok']; ?></span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada produk yang tersedia.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <div class="bottom-nav d-md-none">
        <a href="index.php" class="text-danger text-center text-decoration-none"><i class="fas fa-home d-block"></i><span style="font-size: 10px;">Beranda</span></a>
        <a href="#" class="text-muted text-center text-decoration-none"><i class="fas fa-th-large d-block"></i><span style="font-size: 10px;">Kategori</span></a>
        <a href="#" class="text-muted text-center text-decoration-none"><i class="fas fa-bell d-block"></i><span style="font-size: 10px;">Notif</span></a>
        <a href="#" class="text-muted text-center text-decoration-none"><i class="fas fa-user d-block"></i><span style="font-size: 10px;">Saya</span></a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>