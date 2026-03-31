<?php
// 1. QUERY UNTUK GRAFIK BULANAN (Tahun Berjalan)
$nama_bulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agt", "Sep", "Okt", "Nov", "Des"];
$data_pembelian = array_fill(0, 12, 0); // Isi awal dengan 0 untuk 12 bulan

// Query untuk menjumlahkan qty per bulan di tahun ini
$sql_grafik = "SELECT MONTH(tm.tanggal) as bulan, SUM(tmd.jumlah) as total 
               FROM transaksi_masuk_detail tmd 
               JOIN transaksi_masuk tm ON tmd.id_transaksi = tm.id 
               WHERE YEAR(tm.tanggal) = YEAR(CURDATE()) 
               GROUP BY MONTH(tm.tanggal)";
$res_grafik = $conn->query($sql_grafik);

while($row = $res_grafik->fetch_assoc()) {
    // Kurangi 1 karena array index mulai dari 0 (Januari = index 0)
    $data_pembelian[$row['bulan'] - 1] = (int)$row['total'];
}
?>

<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark"><i class="fas fa-chart-bar text-success me-2"></i>Rekap Pembelian Tahunan</h3>
            <p class="text-muted small">Statistik jumlah barang masuk per bulan di tahun <?= date('Y'); ?>.</p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-dark shadow-sm px-4">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </button>
    </div>
</div>

<div class="row mb-4 d-print-none">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-muted text-uppercase small">Volume Barang Masuk Per Bulan</h6>
                <div style="height: 300px;">
                    <canvas id="chartBulanan"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>



[Image of monthly sales bar chart]


<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <table id="tabelLaporan" class="table table-hover align-middle">
            <thead class="table-light text-uppercase small">
                <tr>
                    <th width="5%">No</th>
                    <th>Tanggal Transaksi</th>
                    <th>Nama Produk</th>
                    <th>Jumlah (Qty)</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $query_tabel = $conn->query("SELECT tm.tanggal, p.nama_produk, tmd.jumlah, s.nama_lengkap 
                                            FROM transaksi_masuk_detail tmd
                                            JOIN transaksi_masuk tm ON tmd.id_transaksi = tm.id
                                            JOIN produk p ON tmd.id_produk = p.id
                                            JOIN staf s ON tm.id_staf = s.id
                                            ORDER BY tm.tanggal DESC");
                $no=1; 
                while($t = $query_tabel->fetch_assoc()): 
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])); ?></td>
                    <td class="fw-bold"><?= $t['nama_produk']; ?></td>
                    <td><span class="badge bg-success-soft text-success">+ <?= $t['jumlah']; ?></span></td>
                    <td><?= $t['nama_lengkap']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxBulan = document.getElementById('chartBulanan').getContext('2d');
new Chart(ctxBulan, {
    type: 'bar',
    data: {
        labels: <?= json_encode($nama_bulan); ?>,
        datasets: [{
            label: 'Total Barang Masuk',
            data: <?= json_encode($data_pembelian); ?>,
            backgroundColor: '#10b981', // Hijau Emerald
            hoverBackgroundColor: '#059669',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return ' ' + context.parsed.y + ' Pcs';
                    }
                }
            }
        },
        scales: {
            y: { 
                beginAtZero: true,
                ticks: { stepSize: 10 },
                grid: { borderDash: [5, 5] } 
            },
            x: { grid: { display: false } }
        }
    }
});
</script>