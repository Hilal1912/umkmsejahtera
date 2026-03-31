<?php
session_start();
require_once 'koneksi.php';
$id = mysqli_real_escape_string($conn, $_GET['id']);

if ($conn->query("DELETE FROM staf WHERE id='$id'")) {
    $_SESSION['pesan'] = "Anggota tim telah dihapus.";
}
header("Location: index.php?menu=staf");
exit();