<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: index.php"); exit; }

// === LOGIC HANDLER (CRUD) ===
// Logic Hapus
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $tabel = $_GET['hapus']; $id = $_GET['id'];
    $pk = ($tabel == 'buku') ? 'id_buku' : (($tabel == 'anggota') ? 'id_anggota' : 'id_admin');
    mysqli_query($koneksi, "DELETE FROM $tabel WHERE $pk='$id'");
    echo "<script>window.location='admin.php?page=$tabel'</script>";
}

// Logic Simpan (Universal untuk Buku, Anggota, Admin)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Simpan Buku
    if (isset($_POST['simpan_buku'])) {
        $judul = $_POST['judul']; $pg = $_POST['pengarang']; $pn = $_POST['penerbit']; $th = $_POST['tahun']; $stok = $_POST['stok'];
        $gambar = $_FILES['gambar']['name']; 
        $img_query = "";
        if ($gambar) {
            move_uploaded_file($_FILES['gambar']['tmp_name'], "foto/$gambar");
            $img_query = ", gambar='$gambar'";
            if(empty($_POST['id'])) $img_query_ins = "'$gambar'"; else $img_query_ins = "";
        } else {
            $img_query_ins = "'book_default.png'";
        }

        if ($_POST['id']) {
            mysqli_query($koneksi, "UPDATE buku SET judul='$judul', pengarang='$pg', penerbit='$pn', tahun='$th', stok='$stok' $img_query WHERE id_buku='$_POST[id]'");
        } else {
            mysqli_query($koneksi, "INSERT INTO buku VALUES (NULL, '$judul', '$pg', '$pn', '$th', '$stok', $img_query_ins)");
        }
        echo "<script>alert('Buku Berhasil Disimpan');window.location='admin.php?page=buku'</script>";
    }

    // 2. Simpan Anggota
    if (isset($_POST['simpan_anggota'])) {
        $nama = $_POST['nama']; $nis = $_POST['nis']; $kls = $_POST['kelas']; $usr = $_POST['user']; $pwd = $_POST['pass'];
        $foto = $_FILES['foto']['name'];
        $foto_query = "";
        if ($foto) {
            move_uploaded_file($_FILES['foto']['tmp_name'], "foto/$foto");
            $foto_query = ", foto='$foto'";
            $foto_ins = "'$foto'";
        } else { $foto_ins = "'default.png'"; }

        if ($_POST['id']) {
            mysqli_query($koneksi, "UPDATE anggota SET nis='$nis', nama_lengkap='$nama', kelas='$kls', username='$usr', password='$pwd' $foto_query WHERE id_anggota='$_POST[id]'");
        } else {
            mysqli_query($koneksi, "INSERT INTO anggota VALUES (NULL, '$nis', '$nama', '$kls', '$usr', '$pwd', $foto_ins)");
        }
        echo "<script>alert('Anggota Berhasil Disimpan');window.location='admin.php?page=anggota'</script>";
    }

    // 3. Simpan Admin
    if (isset($_POST['simpan_admin'])) {
        $nama = $_POST['nama']; $usr = $_POST['user']; $pwd = $_POST['pass'];
        if ($_POST['id']) mysqli_query($koneksi, "UPDATE admin SET nama_lengkap='$nama', username='$usr', password='$pwd' WHERE id_admin='$_POST[id]'");
        else mysqli_query($koneksi, "INSERT INTO admin VALUES (NULL, '$usr', '$pwd', '$nama')");
        echo "<script>window.location='admin.php?page=admin'</script>";
    }

    // 4. Transaksi
    if (isset($_POST['pinjam'])) {
        $agt = $_POST['anggota']; $buku = $_POST['buku']; $tgl = date('Y-m-d');
        mysqli_query($koneksi, "INSERT INTO peminjaman VALUES (NULL, '$agt', '$buku', '$tgl', NULL, 'Dipinjam')");
        mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$buku'");
        echo "<script>window.location='admin.php?page=transaksi'</script>";
    }
}

// Logic Kembalikan Buku
if (isset($_GET['kembali'])) {
    $tgl = date('Y-m-d');
    mysqli_query($koneksi, "UPDATE peminjaman SET tgl_kembali='$tgl', status='Kembali' WHERE id_pinjam='$_GET[kembali]'");
    mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku='$_GET[buku]'");
    echo "<script>window.location='admin.php?page=transaksi'</script>";
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 style="margin:0;">Dashboard Admin</h2>
            <span class="sub-text">Halo, <?=$_SESSION['nama']?></span>
        </div>
        <img src="logo.png" style="width: 50px;">
    </div>

    <div class="menu-grid">
        <a href="admin.php?page=home" class="menu-item <?=($page=='home')?'active':''?>">
            <span class="menu-icon">🏠</span> Home
        </a>
        <a href="admin.php?page=buku" class="menu-item <?=($page=='buku')?'active':''?>">
            <span class="menu-icon">📚</span> Data Buku
        </a>
        <a href="admin.php?page=anggota" class="menu-item <?=($page=='anggota')?'active':''?>">
            <span class="menu-icon">👥</span> Anggota
        </a>
        <a href="admin.php?page=transaksi" class="menu-item <?=($page=='transaksi')?'active':''?>">
            <span class="menu-icon">🔄</span> Transaksi
        </a>
        <a href="admin.php?page=admin" class="menu-item <?=($page=='admin')?'active':''?>">
            <span class="menu-icon">🛡️</span> Admin
        </a>
        <a href="logout.php" class="menu-item" style="border-color: var(--danger); color: var(--danger);">
            <span class="menu-icon">🚪</span> Logout
        </a>
    </div>

    <?php if($page == 'home') { 
        $c_buku = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM buku"));
        $c_agt = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM anggota"));
        $c_pinjam = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE status='Dipinjam'"));
    ?>
    <div class="glass-panel">
        <h3>Ringkasan Data</h3>
        <p class="sub-text">Statistik perpustakaan terkini</p>
        <div class="menu-grid">
            <div class="menu-item"><h1><?=$c_buku?></h1><small>Total Buku</small></div>
            <div class="menu-item"><h1><?=$c_agt?></h1><small>Anggota</small></div>
            <div class="menu-item" style="color: #fbbf24;"><h1><?=$c_pinjam?></h1><small>Sedang Dipinjam</small></div>
        </div>
    </div>

    <?php } elseif($page == 'buku') { 
        $edit = isset($_GET['edit']) ? mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$_GET[edit]'")) : null;
    ?>
    <div class="glass-panel">
        <h3><?= $edit ? 'Edit Data Buku' : 'Tambah Buku Baru' ?></h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?=$edit['id_buku']??''?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="form-group"><label>Judul Buku</label><input type="text" name="judul" value="<?=$edit['judul']??''?>" required></div>
                <div class="form-group"><label>Pengarang</label><input type="text" name="pengarang" value="<?=$edit['pengarang']??''?>" required></div>
                <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" value="<?=$edit['penerbit']??''?>" required></div>
                <div class="form-group"><label>Tahun</label><input type="number" name="tahun" value="<?=$edit['tahun']??''?>" required></div>
                <div class="form-group"><label>Stok</label><input type="number" name="stok" value="<?=$edit['stok']??''?>" required></div>
                <div class="form-group"><label>Cover (Opsional)</label><input type="file" name="gambar"></div>
            </div>
            <button type="submit" name="simpan_buku" class="btn btn-primary btn-block">SIMPAN DATA</button>
        </form>
    </div>
    <div class="glass-panel table-responsive">
        <table>
            <tr><th>Cover</th><th>Info Buku</th><th>Stok</th><th>Aksi</th></tr>
            <?php $q=mysqli_query($koneksi,"SELECT * FROM buku ORDER BY id_buku DESC"); while($d=mysqli_fetch_array($q)){ ?>
            <tr>
                <td><img src="foto/<?=$d['gambar']?>" class="book-cover"></td>
                <td><b><?=$d['judul']?></b><br><span class="sub-text"><?=$d['pengarang']?></span></td>
                <td><?=$d['stok']?></td>
                <td>
                    <a href="admin.php?page=buku&edit=<?=$d['id_buku']?>" class="btn btn-success" style="padding: 5px 10px;">✎</a>
                    <a href="admin.php?hapus=buku&id=<?=$d['id_buku']?>" class="btn btn-danger" style="padding: 5px 10px;" onclick="return confirm('Hapus?')">🗑</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <?php } elseif($page == 'anggota') { 
        $edit = isset($_GET['edit']) ? mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$_GET[edit]'")) : null;
    ?>
    <div class="glass-panel">
        <h3><?= $edit ? 'Edit Anggota' : 'Tambah Anggota' ?></h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?=$edit['id_anggota']??''?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="form-group"><input type="text" name="nis" placeholder="NIS" value="<?=$edit['nis']??''?>" required></div>
                <div class="form-group"><input type="text" name="nama" placeholder="Nama Lengkap" value="<?=$edit['nama_lengkap']??''?>" required></div>
                <div class="form-group"><input type="text" name="kelas" placeholder="Kelas" value="<?=$edit['kelas']??''?>" required></div>
                <div class="form-group"><input type="text" name="user" placeholder="Username" value="<?=$edit['username']??''?>" required></div>
                <div class="form-group"><input type="text" name="pass" placeholder="Password" value="<?=$edit['password']??''?>" required></div>
                <div class="form-group"><label>Foto</label><input type="file" name="foto"></div>
            </div>
            <button type="submit" name="simpan_anggota" class="btn btn-primary btn-block">SIMPAN ANGGOTA</button>
        </form>
    </div>
    <div class="glass-panel table-responsive">
        <table>
            <tr><th>Profil</th><th>Detail Siswa</th><th>Aksi</th></tr>
            <?php $q=mysqli_query($koneksi,"SELECT * FROM anggota ORDER BY id_anggota DESC"); while($d=mysqli_fetch_array($q)){ ?>
            <tr>
                <td><img src="foto/<?=$d['foto']?>" class="avatar-small"></td>
                <td><b><?=$d['nama_lengkap']?></b><br><span class="sub-text"><?=$d['kelas']?> (NIS: <?=$d['nis']?>)</span></td>
                <td>
                    <a href="admin.php?page=anggota&edit=<?=$d['id_anggota']?>" class="btn btn-success" style="padding:5px 10px;">✎</a>
                    <a href="admin.php?hapus=anggota&id=<?=$d['id_anggota']?>" class="btn btn-danger" style="padding:5px 10px;" onclick="return confirm('Hapus?')">🗑</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <?php } elseif($page == 'transaksi') { ?>
    <div class="glass-panel">
        <h3>Input Peminjaman</h3>
        <form method="POST">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <select name="anggota" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php $q=mysqli_query($koneksi,"SELECT * FROM anggota"); while($d=mysqli_fetch_array($q)) echo "<option value='$d[id_anggota]'>$d[nama_lengkap]</option>"; ?>
                </select>
                <select name="buku" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php $q=mysqli_query($koneksi,"SELECT * FROM buku WHERE stok > 0"); while($d=mysqli_fetch_array($q)) echo "<option value='$d[id_buku]'>$d[judul]</option>"; ?>
                </select>
            </div>
            <br>
            <button type="submit" name="pinjam" class="btn btn-primary btn-block">PROSES PINJAM</button>
        </form>
    </div>
    <div class="glass-panel table-responsive">
        <table>
            <tr><th>Peminjam</th><th>Buku</th><th>Tgl Pinjam</th><th>Aksi</th></tr>
            <?php $q=mysqli_query($koneksi,"SELECT * FROM peminjaman JOIN anggota ON peminjaman.id_anggota=anggota.id_anggota JOIN buku ON peminjaman.id_buku=buku.id_buku ORDER BY id_pinjam DESC"); while($d=mysqli_fetch_array($q)){ ?>
            <tr>
                <td><?=$d['nama_lengkap']?></td>
                <td><?=$d['judul']?></td>
                <td><?=$d['tgl_pinjam']?></td>
                <td>
                    <?php if($d['status']=='Dipinjam'){ ?>
                        <a href="admin.php?kembali=<?=$d['id_pinjam']?>&buku=<?=$d['id_buku']?>" class="btn btn-primary" style="padding:5px 15px;">Kembalikan</a>
                    <?php } else { echo "<span style='color:var(--success)'>✅ Selesai</span>"; } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <?php } elseif($page == 'admin') { 
        $edit = isset($_GET['edit']) ? mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM admin WHERE id_admin='$_GET[edit]'")) : null;
    ?>
    <div class="glass-panel">
        <h3>Kelola Admin</h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?=$edit['id_admin']??''?>">
            <div class="form-group"><input type="text" name="nama" placeholder="Nama Admin" value="<?=$edit['nama_lengkap']??''?>" required></div>
            <div class="form-group"><input type="text" name="user" placeholder="Username" value="<?=$edit['username']??''?>" required></div>
            <div class="form-group"><input type="text" name="pass" placeholder="Password" value="<?=$edit['password']??''?>" required></div>
            <button type="submit" name="simpan_admin" class="btn btn-primary btn-block">SIMPAN ADMIN</button>
        </form>
    </div>
    <div class="glass-panel table-responsive">
        <table>
            <tr><th>Nama</th><th>Username</th><th>Aksi</th></tr>
            <?php $q=mysqli_query($koneksi,"SELECT * FROM admin"); while($d=mysqli_fetch_array($q)){ ?>
            <tr>
                <td><?=$d['nama_lengkap']?></td>
                <td><?=$d['username']?></td>
                <td>
                    <a href="admin.php?page=admin&edit=<?=$d['id_admin']?>" class="btn btn-success">✎</a>
                    <?php if($d['username']!='admin') { ?>
                    <a href="admin.php?hapus=admin&id=<?=$d['id_admin']?>" class="btn btn-danger" onclick="return confirm('Hapus?')">🗑</a>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
    <?php } ?>
</div>
</body>
</html>
