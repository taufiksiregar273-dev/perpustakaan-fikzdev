<?php
$koneksi = mysqli_connect("localhost", "root", "", "perpustakaanfikzdev");
// Cek error jika ada
if (!$koneksi) { die("Koneksi Database Gagal: " . mysqli_connect_error()); }
?>
