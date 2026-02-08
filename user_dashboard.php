<?php
session_start();
include 'koneksi.php';
if ($_SESSION['role'] != 'user') { header("Location: index.php"); exit; }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="nav-bar">
        <h3>Hai, <?php echo $_SESSION['nama']; ?></h3>
        <a href="logout.php"><button class="btn-logout">Logout</button></a>
    </div>

    <div class="card-glass">
        <img src="logo.png" style="width: 80px; margin-bottom:10px;">
        <h2>Pustaka Digital</h2>
        <input type="text" placeholder="Cari judul buku di sini..." style="width: 80%; text-align:center;">
    </div>

    <h3 style="margin-left: 10px;">Koleksi Terbaru</h3>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM buku LIMIT 6");
        while($d = mysqli_fetch_array($data)){
        ?>
        <div class="card-glass" style="padding: 15px; text-align: left;">
            <div style="height: 120px; background: #ddd; border-radius: 10px; margin-bottom: 10px; display:flex; align-items:center; justify-content:center; color:#333;">
                COVER
            </div>
            <h4 style="font-size: 14px; margin: 0;"><?php echo $d['judul']; ?></h4>
            <p style="font-size: 12px; opacity: 0.8;"><?php echo $d['pengarang']; ?></p>
            <span class="badge">Rak: <?php echo $d['lokasi_rak']; ?></span>
        </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
