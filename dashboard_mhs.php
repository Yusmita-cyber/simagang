<?php
session_start();
include 'koneksi.php';

// 1. SET TIMEZONE AGAR REAL-TIME WIB
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['id'])) { header("Location: index.php"); exit; }

// Titik Koordinat BPSDM PROVSU
$kantor_lat = 3.599710; 
$kantor_long = 98.686772;

function hitungJarak($lat1, $lon1, $lat2, $lon2) {
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    return acos($dist) * 60 * 1.1515 * 1.609344 * 1000; // Hasil dalam Meter
}

if (isset($_POST['kirim_absen'])) {
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'] ?? '';
    $lat_mhs = $_POST['latitude'];
    $long_mhs = $_POST['longitude'];
    
    // Hitung jarak mahasiswa ke kantor
    $jarak = hitungJarak($lat_mhs, $long_mhs, $kantor_lat, $kantor_long);

    if ($status == 'Hadir' && $jarak > 100) {
        $msg = "<div style='color:red; font-weight:bold;'>DITOLAK! Anda berada di luar area BPSDM PROVSU (Jarak: ".round($jarak)." meter).</div>";
    } else {
        $id_mhs = $_SESSION['id'];
        
        // 2. MENGGUNAKAN WAKTU YANG SUDAH DI-SET KE ASIA/JAKARTA
        $waktu_sekarang = date('Y-m-d H:i:s');
        
        $query = "INSERT INTO absensi (mahasiswa_id, status, keterangan, latitude, longitude, waktu) 
                  VALUES ('$id_mhs', '$status', '$keterangan', '$lat_mhs', '$long_mhs', '$waktu_sekarang')";
        
        if (mysqli_query($conn, $query)) {
            $msg = "<div style='color:green; font-weight:bold;'>Absensi Berhasil Dicatat pada $waktu_sekarang WIB</div>";
        } else {
            $msg = "<div style='color:red;'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Absen Mahasiswa | SIMAGANG</title>
    <script>
        function toggleKet() {
            var status = document.getElementById("status").value;
            document.getElementById("box_ket").style.display = (status == "Tidak Hadir") ? "block" : "none";
        }
        
        // Mengambil koordinat secara otomatis saat halaman dibuka
        window.onload = function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(p) {
                    document.getElementById('lat').value = p.coords.latitude;
                    document.getElementById('long').value = p.coords.longitude;
                }, function(error) {
                    alert("Gagal mendeteksi lokasi. Pastikan GPS aktif.");
                });
            }
        };
    </script>
</head>
<body>
    <h2>SIMAGANG | Absensi Mahasiswa</h2>
    
    <?= $msg ?? ''; ?>
    
    <form method="post">
        <input type="hidden" name="latitude" id="lat">
        <input type="hidden" name="longitude" id="long">
        
        <p>Status Kehadiran:</p>
        <select name="status" id="status" onchange="toggleKet()" required>
            <option value="Hadir">Hadir</option>
            <option value="Tidak Hadir">Tidak Hadir</option>
        </select>
        
        <div id="box_ket" style="display:none; margin-top:10px;">
            <p>Alasan Tidak Hadir / Keterangan:</p>
            <textarea name="keterangan" rows="3" style="width: 100%; max-width: 300px;"></textarea>
        </div>
        
        <br><br>
        <button type="submit" name="kirim_absen" style="padding: 10px 20px; cursor: pointer;">Kirim Absensi</button>
    </form>
    
    <p style="margin-top: 20px;"><a href="logout.php">Logout</a></p>
</body>
</html>