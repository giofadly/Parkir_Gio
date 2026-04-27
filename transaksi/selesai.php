<?php
include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi,"UPDATE transaksi SET
status='SELESAI'
WHERE id='$id'");

header("Location: ../dashboard/index.php");
?>