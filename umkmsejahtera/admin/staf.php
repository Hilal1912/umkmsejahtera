<?php
// Ambil data dari database
$query = $conn->query("SELECT * FROM staf ORDER BY id DESC");
?>

<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Staf 👥</h2>
            <p class="text-muted small">Atur hak akses dan profil anggota tim kamu.</p>
        </div>
        <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#modalTambahStaf">
            <i class="fas fa-plus-circle me-2"></i> Tambah Anggota
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table id="tabelStaf" class="table table-hover align-middle" style="width:100%">
                <thead>
                    <tr class="text-muted small">
                        <th width="5%">NO</th>
                        <th>NAMA LENGKAP</th>
                        <th>USERNAME</th>
                        <th>HAK AKSES</th>
                        <th width="15%" class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($s = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><span class="fw-bold text-dark"><?= $s['nama_lengkap']; ?></span></td>
                        <td><code class="bg-light px-2 py-1 rounded text-primary"><?= $s['username']; ?></code></td>
                        <td>
                            <?php if($s['role'] == 'admin'): ?>
                                <span class="badge bg-indigo-soft text-primary px-3 py-2 rounded-pill" style="background-color: #e0e7ff;">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-slate-soft text-secondary px-3 py-2 rounded-pill" style="background-color: #f1f5f9;">Staf</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group shadow-sm rounded-3">
                                <a href="index.php?menu=edit_staf&id=<?= $s['id']; ?>" class="btn btn-sm btn-white border">
                                    <i class="fas fa-edit text-warning"></i>
                                </a>
                                <a href="staf_hapus.php?id=<?= $s['id']; ?>" class="btn btn-sm btn-white border" onclick="return confirm('Hapus staf ini?')">
                                    <i class="fas fa-trash text-danger"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahStaf" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="staf_proses.php" method="POST">
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="fw-bold">Tambah Anggota Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control bg-light border-0 py-2" placeholder="Nama asli staf" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Username</label>
                            <input type="text" name="username" class="form-control bg-light border-0 py-2" placeholder="user123" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Role</label>
                            <select name="role" class="form-select bg-light border-0 py-2">
                                <option value="staf">Staf</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">Password</label>
                        <input type="password" name="password" class="form-control bg-light border-0 py-2" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="submit" name="tambah" class="btn btn-primary w-100 py-2 rounded-3 shadow-sm">Simpan Data Staf</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    if ($('#tabelStaf').length > 0 && !$.fn.DataTable.isDataTable('#tabelStaf')) {
        $('#tabelStaf').DataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json" }
        });
    }
});
</script>