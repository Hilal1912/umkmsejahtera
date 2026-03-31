<footer class="mt-auto py-3 bg-white border-top shadow-sm">
        <div class="container text-center">
            <span class="text-muted small">
                © 2026 <strong>UMKM SEJAHTERA</strong>. Developed by 
                <span class="text-primary fw-bold">Ibrahim Hilal</span> - 
                Informatika UIN Siber Syekh Nurjati Cirebon
            </span>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        // Cek jika ada tabel dengan ID 'tabelProduk'
        if ($('#tabelProduk').length > 0) {
            // Pastikan tidak di-reinitialise untuk menghindari error alert
            if (!$.fn.DataTable.isDataTable('#tabelProduk')) {
                $('#tabelProduk').DataTable({
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
                    },
                    "pageLength": 5,
                    "lengthMenu": [[5, 10, 25, -1], [5, 10, 25, "Semua"]]
                });
            }
        }
    });
    </script>
</body>
</html>