<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'koneksi.php';

// Ambil dan bersihkan ID dari URL
$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data lama untuk ditampilkan di form
$ambil = $conn->query("SELECT * FROM produk WHERE id = '$id'");
$data  = $ambil->fetch_assoc();

if (isset($_POST['update'])) {
    // 1. Ambil data dari FORM (Ganti sesuai nama input di form kamu)
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    
    // 2. BUAT PERINTAHNYA (Ini yang tadi hilang!)
    $sql = "UPDATE produk SET 
            nama_produk = '$nama', 
            harga = '$harga', 
            stok = '$stok' 
            WHERE id = '$id'";

    // 3. Jalankan perintahnya
    if ($conn->query($sql)) {
        $_SESSION['pesan'] = "Produk berhasil diperbarui!";
        header("Location: index.php?menu=produk"); 
        exit(); 
    } else {
        // Tampilkan error kalau query gagal
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Produk - UMKM Sejahtera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container">
        <div class="card shadow-sm mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <h4>Edit Produk</h4>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" value="<?= $data['nama_produk']; ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Foto Saat Ini</label><br>
                        <img src="../admin/gambar/<?= $data['foto']; ?>" width="100" class="mb-2 border rounded">
                        <input type="file" name="foto" class="form-control">
                        <small class="text-muted">*Kosongkan jika tidak ingin ganti foto</small>
                    </div>
                    <button type="submit" name="update" class="btn btn-success w-100">Simpan Perubahan</button>
                    <a href="produk.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>