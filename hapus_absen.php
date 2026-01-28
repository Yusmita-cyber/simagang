<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $hapus = mysqli_query($conn, "DELETE FROM absensi WHERE id = '$id'");

    if ($hapus) {
        header("Location: dashboard_admin.php?pesan=hapus_sukses");
    } else {
        echo "Gagal menghapus data.";
    }
}
?>