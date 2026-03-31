<?php
require_once 'koneksi.php';
$id = mysqli_real_escape_string($conn, $_GET['id']);
$data = $conn->query("SELECT * FROM staf WHERE id='$id'")->fetch_assoc();

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $role = $_POST['role'];

    // Jika password diisi, update password baru. Jika kosong, pakai yang lama.
    if (!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE staf SET nama_lengkap='$nama', username='$user', password='$pass', role='$role' WHERE id='$id'";
    } else {
        $sql = "UPDATE staf SET nama_lengkap='$nama', username='$user', role='$role' WHERE id='$id'";
    }

    if ($conn->query($sql)) {
        $_SESSION['pesan'] = "Profil <b>$nama</b> berhasil diperbarui!";
        echo "<script>window.location='index.php?menu=staf';</script>";
        exit();
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h4 class="fw-bold mb-4 text-center">Edit Profil Staf</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold text-muted">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= $data['nama_lengkap']; ?>" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="small fw-bold text-muted">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $data['username']; ?>" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="small fw-bold text-muted">Role</label>
                        <select name="role" class="form-select">
                            <option value="staf" <?= $data['role'] == 'staf' ? 'selected' : ''; ?>>Staf</option>
                            <option value="admin" <?= $data['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="small fw-bold text-muted">Password Baru</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti">
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="update" class="btn btn-primary py-2 rounded-3">Simpan Perubahan</button>
                    <a href="index.php?menu=staf" class="btn btn-light text-muted">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>