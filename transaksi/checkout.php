<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE id='$id'");
$d = mysqli_fetch_array($data);

$masuk = strtotime($d['waktu_masuk']);
$keluar = strtotime(date("Y-m-d H:i:s"));

$durasi = ($keluar - $masuk) / 60;
$biaya = ceil($durasi/60) * 2000;

mysqli_query($koneksi,"UPDATE transaksi SET
waktu_keluar = NOW(),
durasi = '$durasi',
biaya = '$biaya',
status = 'Tutup Palang'
WHERE id='$id'");

header("Location: ../dashboard/index.php");
?>