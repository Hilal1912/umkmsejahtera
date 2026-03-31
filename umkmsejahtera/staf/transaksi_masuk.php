<?php
// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang_masuk'])) {
    $_SESSION['keranjang_masuk'] = [];
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Input Barang Masuk 📥</h2>
        <p class="text-muted">Gunakan form ini untuk menambah stok berbagai produk sekaligus.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Pilih Produk</h5>
            <form action="transaksi_masuk_keranjang.php?aksi=tambah" method="POST">
                <div class="mb-3">
                    <label class="small fw-bold">Nama Produk</label>
                    <select name="id_produk" class="form-select bg-light border-0" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php
                        $produk = $conn->query("SELECT * FROM produk ORDER BY nama_produk ASC");
                        while($p = $produk->fetch_assoc()) echo "<option value='{$p['id']}'>{$p['nama_produk']} (Stok: {$p['stok']})</option>";
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">Jumlah Masuk</label>
                    <input type="number" name="jumlah" class="form-control bg-light border-0" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 shadow-sm">Tambah ke List</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Daftar Barang yang Akan Masuk</h5>
            <table class="table align-middle">
                <thead>
                    <tr class="small text-muted">
                        <th>PRODUK</th>
                        <th width="20%">JUMLAH</th>
                        <th width="10%">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($_SESSION['keranjang_masuk'])): ?>
                        <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada barang di list.</td></tr>
                    <?php else: 
                        foreach($_SESSION['keranjang_masuk'] as $id => $item): ?>
                        <tr>
                            <td class="fw-bold"><?= $item['nama']; ?></td>
                            <td><span class="badge bg-success">+ <?= $item['qty']; ?></span></td>
                            <td><a href="transaksi_masuk_keranjang.php?aksi=hapus&id=<?= $id; ?>" class="text-danger"><i class="fas fa-times-circle"></i></a></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
            
            <?php if(!empty($_SESSION['keranjang_masuk'])): ?>
            <form action="transaksi_masuk_proses.php" method="POST" class="mt-3">
                <div class="mb-3">
                    <label class="small fw-bold">Keterangan (Opsional)</label>
                    <textarea name="keterangan" class="form-control bg-light border-0" placeholder="Contoh: Re-stock dari Supplier A"></textarea>
                </div>
                <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow">PROSES & UPDATE STOK</button>
                <a href="transaksi_masuk_keranjang.php?aksi=kosongkan" class="btn btn-link btn-sm w-100 text-muted mt-2 text-decoration-none">Kosongkan List</a>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>