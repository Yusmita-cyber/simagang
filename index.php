<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Menggunakan kolom 'username' sesuai database kamu
    $q = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE username='$email' AND password='$password'");

    if (mysqli_num_rows($q) > 0) {
        $d = mysqli_fetch_assoc($q);
        $_SESSION['id'] = $d['id'];
        $_SESSION['nama'] = $d['nama'];

        header("Location: dashboard_mhs.php");
        exit;
    } else {
        $error = "Username atau Password mahasiswa salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIMAGANG | Login</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background: white; width: 350px; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; }
        h2 { color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background: #218838; }
        .error { color: #d9534f; background: #f9dfde; padding: 10px; border-radius: 5px; font-size: 14px; margin-bottom: 15px; }
        .admin-link { margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee; font-size: 14px; }
        .admin-link a { color: #007bff; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Login Mahasiswa</h2>

    <?php if (isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="email" placeholder="Username / Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Masuk Sekarang</button>
    </form>

    <div class="admin-link">
        Hubungi Admin? Atau <br>
        <strong><a href="login_admin.php">Masuk Sebagai Admin →</a></strong>
    </div>
</div>

</body>
</html>