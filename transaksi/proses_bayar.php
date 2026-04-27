<?php
include '../config/koneksi.php';

require '../vendor/autoload.php';
use Bluerhinos\phpMQTT;

$id = $_GET['id'];

// ambil data
$data = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT * FROM transaksi WHERE id='$id'"
));

$masuk = strtotime($data['waktu_masuk']);
$keluar = time();

$durasi = ceil(($keluar - $masuk) / 60);

// biaya
$tarif = 2000;
$biaya = ceil($durasi / 60) * $tarif;

// update transaksi
mysqli_query($koneksi,
"UPDATE transaksi SET
 waktu_keluar = NOW(),
 durasi = '$durasi',
 biaya = '$biaya',
 status = 'OUT'
 WHERE id='$id'"
);

// MQTT buka palang
$server = "broker.hivemq.com";
$mqtt = new phpMQTT($server, 1883, "checkout-" . rand());

if ($mqtt->connect()) {
    $mqtt->publish("parking/gio/entry/servo", "OPEN", 0);
    $mqtt->close();
}

header("Location: ../dashboard/index.php");
exit;
?>