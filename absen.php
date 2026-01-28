<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id'])) {
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SIMAGANG - Absensi</title>
</head>
<body>

<h2>SIMAGANG | Absensi Mahasiswa</h2>

<form method="post">
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="long" id="long">

    <label>Status Kehadiran:</label><br>
    <select name="status">
        <option value="Hadir">Hadir</option>
        <option value="Tidak Hadir">Tidak Hadir</option>
    </select><br><br>

    <button name="absen">Kirim Absensi</button>
</form>

<p id="info"></p>

<script>
navigator.geolocation.getCurrentPosition(
    function(pos){
        document.getElementById("lat").value = pos.coords.latitude;
        document.getElementById("long").value = pos.coords.longitude;
        document.getElementById("info").innerHTML = "📍 Lokasi terdeteksi";
    },
    function(){
        document.getElementById("info").innerHTML = "❌ Lokasi tidak diizinkan";
    }
);
</script>

<?php
if (isset($_POST['absen'])) {
    $id = $_SESSION['id'];
    $status = $_POST['status'];
    $lat = $_POST['lat'];
    $long = $_POST['long'];
    $waktu = date("Y-m-d H:i:s");

    mysqli_query($conn,"INSERT INTO absensi VALUES(
        '',
        '$id',
        '$status',
        '$lat',
        '$long',
        '$waktu'
    )");

    echo "<p>✅ Absensi berhasil dicatat</p>";
}
?>

<a href="dashboard_mhs.php">⬅ Kembali</a>

</body>
</html>
