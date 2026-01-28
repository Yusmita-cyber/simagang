<?php
session_start();
include 'koneksi.php';

// Memastikan hanya admin yang bisa akses
if (!isset($_SESSION['admin_id'])) { 
    header("Location: login_admin.php"); 
    exit; 
}

// Mengambil data absensi digabung dengan data mahasiswa
$q = mysqli_query($conn, "SELECT absensi.*, mahasiswa.nama, mahasiswa.kampus 
                          FROM absensi JOIN mahasiswa ON absensi.mahasiswa_id = mahasiswa.id 
                          ORDER BY absensi.waktu DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin | SIMAGANG</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
        .logout-btn { padding: 8px 15px; background-color: #dc3545; color: white; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-hapus { background-color: #ff4d4d; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .btn-hapus:hover { background-color: #cc0000; }
    </style>
</head>
<body>
    <h2>Rekap Absensi Mahasiswa Magang</h2>
    <a href="logout.php" class="logout-btn">Logout</a><br><br>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_sukses'): ?>
        <p style="color: green; font-weight: bold;">Data berhasil dihapus!</p>
    <?php endif; ?>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Mahasiswa</th>
            <th>Kampus</th>
            <th>Status</th>
            <th>Keterangan</th>
            <th>Waktu Absen</th>
            <th>Lokasi (Lat, Long)</th>
            <th>Aksi</th>
        </tr>
        <?php $no=1; while($d = mysqli_fetch_assoc($q)): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['kampus']; ?></td>
            <td><?= $d['status']; ?></td>
            <td><?= !empty($d['keterangan']) ? $d['keterangan'] : '-'; ?></td>
            <td><?= date('d-m-Y H.i', strtotime($d['waktu'])); ?></td>
            <td><?= $d['latitude'] . ", " . $d['longitude']; ?></td>
            <td>
                <a href="hapus_absen.php?id=<?= $d['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>