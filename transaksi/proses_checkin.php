<?php
session_start();
include '../config/koneksi.php';

$no = $_POST['no_kartu'];

$cek = mysqli_query($koneksi,"SELECT * FROM transaksi 
WHERE no_kartu='$no' AND status='IN'");

if(mysqli_num_rows($cek)==0){
    mysqli_query($koneksi,"INSERT INTO transaksi 
    (no_kartu,waktu_masuk,status)
    VALUES ('$no',NOW(),'IN')");

    $_SESSION['pesan'] = "Berhasil Check In";
}else{
    $_SESSION['pesan'] = "Sudah parkir";
}

header("Location: ../dashboard/index.php");
exit;
?>