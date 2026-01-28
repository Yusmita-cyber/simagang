<!DOCTYPE html>
<html>
<head>
    <title>SIMAGANG - Registrasi</title>
</head>
<body>

<h2>SIMAGANG | Registrasi Mahasiswa Magang</h2>

<form method="post">
    <input type="text" name="nama" placeholder="Nama Lengkap" required><br><br>
    <input type="text" name="kampus" placeholder="Asal Kampus" required><br><br>
    <input type="text" name="lama" placeholder="Lama Magang" required><br><br>
    <input type="text" name="ruangan" placeholder="Penempatan Ruangan" required><br><br>
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <button name="daftar">Daftar</button>
</form>

<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
    mysqli_query($conn,"INSERT INTO mahasiswa VALUES(
        '',
        '$_POST[nama]',
        '$_POST[kampus]',
        '$_POST[lama]',
        '$_POST[ruangan]',
        '$_POST[username]',
        '$_POST[password]'
    )");

    echo "<p>Registrasi berhasil</p>";
}
?>

</body>
</html>
