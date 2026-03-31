<?php
$sql = "SELECT tk.tanggal, p.nama_produk, tkd.jumlah, tkd.harga_jual, (tkd.jumlah * tkd.harga_jual) as total
        FROM transaksi_keluar_detail tkd
        JOIN transaksi_keluar tk ON tkd.id_transaksi = tk.id
        JOIN produk p ON tkd.id_produk = p.id
        ORDER BY tk.tanggal DESC";
$query = $conn->query($sql);
?>

<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold"><i class="fas fa-arrow-up text-danger me-2"></i>Laporan Penjualan</h3>
            <p class="text-muted small">Rekapitulasi omzet dan barang keluar.</p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-dark shadow-sm">
            <i class="fas fa-print me-1"></i> Cetak PDF
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <table id="tabelLaporanKeluar" class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $grand_total = 0;
                $no=1; 
                while($row = $query->fetch_assoc()): 
                    $grand_total += $row['total'];
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                    <td class="fw-bold"><?= $row['nama_produk']; ?></td>
                    <td><span class="badge bg-danger-soft text-danger">- <?= $row['jumlah']; ?></span></td>
                    <td class="text-end fw-bold">Rp <?= number_format($row['total'],0,',','.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot class="table-secondary fw-bold">
                <tr>
                    <td colspan="4" class="text-center">TOTAL PENDAPATAN</td>
                    <td class="text-end text-primary">Rp <?= number_format($grand_total,0,',','.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#tabelLaporanKeluar').DataTable();
});
</script>