<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM transaksi WHERE id='$id'"));

$masuk = strtotime($data['waktu_masuk']);
$keluar = time();

$durasi = ceil(($keluar - $masuk)/60);
$biaya = 2000 + ($durasi * 100);

/* UPDATE JADI OUT */
mysqli_query($koneksi,"UPDATE transaksi SET
waktu_keluar = NOW(),
durasi='$durasi',
biaya='$biaya',
status='OUT'
WHERE id='$id'");

/* BUKA PALANG */
file_get_contents("http://localhost/parkir/api/mqtt_publish.php?topic=parking/gio/exit/servo&msg=OPEN");

header("Location: ../dashboard/index.php");