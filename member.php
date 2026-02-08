<?php
session_start();
include 'koneksi.php';
if ($_SESSION['role'] != 'anggota') { header("Location: index.php"); exit; }

$id = $_SESSION['id_anggota'];
$saya = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="glass-panel" style="text-align: center; display: flex; align-items: center; flex-direction: column;">
        <img src="foto/<?=$saya['foto']?>" class="avatar-profile">
        <h2>Halo, <?=$saya['nama_lengkap']?></h2>
        <span class="sub-text">Kelas: <?=$saya['kelas']?> | NIS: <?=$saya['nis']?></span>
        <a href="logout.php" class="btn btn-danger" style="margin-top: 10px;">Logout</a>
    </div>

    <div class="glass-panel table-responsive">
        <h3>📖 Buku yang Kamu Pinjam</h3>
        <table>
            <tr><th>Buku</th><th>Tgl Pinjam</th><th>Status</th></tr>
            <?php 
            $q = mysqli_query($koneksi, "SELECT * FROM peminjaman JOIN buku ON peminjaman.id_buku = buku.id_buku WHERE id_anggota='$id' ORDER BY id_pinjam DESC");
            if(mysqli_num_rows($q) == 0) { echo "<tr><td colspan='3' style='text-align:center'>Belum ada peminjaman.</td></tr>"; }
            while($d = mysqli_fetch_array($q)){ 
            ?>
            <tr>
                <td><?=$d['judul']?></td>
                <td><?=$d['tgl_pinjam']?></td>
                <td><?= ($d['status']=='Dipinjam') ? '<span style="color:#fbbf24">Sedang Dipinjam</span>' : '<span style="color:var(--success)">Dikembalikan</span>' ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <h3 style="margin-left: 10px; border-left: 4px solid var(--primary); padding-left: 10px;">Katalog Perpustakaan</h3>
    <br>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 20px;">
        <?php 
        $q = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku DESC");
        while($b = mysqli_fetch_array($q)){ 
        ?>
        <div class="glass-panel" style="padding: 15px; margin:0; text-align: center; transition: 0.3s;">
            <img src="foto/<?=$b['gambar']?>" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
            <h4 style="font-size: 0.95rem; margin-bottom: 5px; height: 40px; overflow: hidden;"><?=$b['judul']?></h4>
            <span class="sub-text" style="font-size: 0.8rem;"><?=$b['pengarang']?></span>
            <div style="margin-top: 10px; font-size: 0.8rem; color: var(--primary);">
                Stok: <?=$b['stok']?>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
