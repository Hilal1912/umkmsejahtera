<?php
$query = $conn->query("SELECT * FROM produk ORDER BY stok ASC");
?>

<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <h3 class="fw-bold"><i class="fas fa-clipboard-list me-2"></i>Laporan Inventaris Produk</h3>
        <button onclick="window.print()" class="btn btn-dark shadow-sm">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <table class="table table-bordered align-middle">
            <thead class="bg-light">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga Satuan</th>
                    <th>Sisa Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($row = $query->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td class="fw-bold"><?= $row['nama_produk']; ?></td>
                    <td>Rp <?= number_format($row['harga'],0,',','.'); ?></td>
                    <td><?= $row['stok']; ?> Pcs</td>
                    <td>
                        <?php if($row['stok'] <= 5): ?>
                            <span class="badge bg-danger">Hampir Habis!</span>
                        <?php else: ?>
                            <span class="badge bg-success">Tersedia</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>