<?php
session_start();
include 'koneksi.php';
if ($_SESSION['role'] != 'admin') { header("Location: index.php"); exit; }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="nav-bar">
        <h3>Halo, <?php echo $_SESSION['nama']; ?> (Admin)</h3>
        <a href="logout.php"><button class="btn-logout">Logout</button></a>
    </div>

    <div class="card-glass">
        <img src="logo.png" style="width: 60px; height: 60px;">
        <h2>Manajemen Buku</h2>
        <p>Kelola data perpustakaan sekolah</p>
    </div>

    <div class="card-glass" style="text-align: left;">
        <h3>Daftar Koleksi Buku</h3>
        <button style="width: auto; padding: 10px 20px; margin-bottom: 15px;">+ Tambah Buku</button>
        
        <div style="overflow-x:auto;">
            <table>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Lokasi Rak</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM buku");
                while($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['judul']; ?></td>
                    <td><?php echo $d['pengarang']; ?></td>
                    <td><?php echo $d['lokasi_rak']; ?></td>
                    <td><?php echo $d['jumlah_buku']; ?></td>
                    <td>
                        <a href="#" style="color:#f1c40f; text-decoration:none;">Edit</a> | 
                        <a href="#" style="color:#e74c3c; text-decoration:none;">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
