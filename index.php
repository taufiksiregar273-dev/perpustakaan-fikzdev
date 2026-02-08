<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung lempar ke halaman yang sesuai
if (isset($_SESSION['role'])) {
    if($_SESSION['role'] == 'admin') header("Location: admin.php");
    else header("Location: member.php");
    exit;
}

if (isset($_POST['login'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Cek Admin
    $q_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    // Cek User
    $q_user = mysqli_query($koneksi, "SELECT * FROM anggota WHERE username='$user' AND password='$pass'");

    if (mysqli_num_rows($q_admin) > 0) {
        $d = mysqli_fetch_assoc($q_admin);
        $_SESSION['role'] = 'admin';
        $_SESSION['nama'] = $d['nama_lengkap'];
        header("Location: admin.php");
    } elseif (mysqli_num_rows($q_user) > 0) {
        $d = mysqli_fetch_assoc($q_user);
        $_SESSION['role'] = 'anggota';
        $_SESSION['id_anggota'] = $d['id_anggota'];
        $_SESSION['nama'] = $d['nama_lengkap'];
        header("Location: member.php");
    } else {
        $error = "Akun tidak ditemukan atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="glass-panel" style="width: 100%; max-width: 400px; text-align: center;">
        <img src="logo.png" style="width: 90px; margin-bottom: 10px; drop-shadow: 0 0 15px rgba(255,255,255,0.2);">
        
        <h2>Selamat Datang</h2>
        <span class="sub-text">Sistem Perpustakaan Digital SMK N1 Jorlang Hataran</span>

        <?php if(isset($error)) { echo "<div style='background:rgba(239,68,68,0.2); color:#ef4444; padding:10px; border-radius:8px; margin-bottom:15px; font-size:0.9rem;'>⚠️ $error</div>"; } ?>

        <form method="POST">
            <div class="form-group">
                <input type="text" name="user" placeholder="Username" required autocomplete="off">
            </div>
            <div class="form-group">
                <input type="password" name="pass" placeholder="Password" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary btn-block">MASUK APLIKASI</button>
        </form>
        
        <div style="margin-top: 25px; font-size: 0.8rem; opacity: 0.5;">
            &copy; 2026 FikzDEV Library System
        </div>
    </div>
</div>

</body>
</html>
