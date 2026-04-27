<?php
require '../vendor/autoload.php';
require '../config/koneksi.php';

use PhpMqtt\Client\MqttClient;

$server = 'broker.hivemq.com';
$port   = 1883;
$clientId = 'web-' . rand();

// ambil data dari URL
$topic = $_GET['topic'] ?? '';
$msg   = $_GET['msg'] ?? '';
$id    = $_GET['id'] ?? '';

if (!$topic || !$msg || !$id) {
    die("Parameter tidak lengkap!");
}

$mqtt = new MqttClient($server, $port, $clientId);

try {

    // 🔥 CONNECT MQTT
    $mqtt->connect();

    // 🔥 KIRIM PERINTAH BUKA PALANG EXIT
    $mqtt->publish($topic, $msg, 0);

    // 🔥 DISCONNECT SETELAH PUBLISH
    $mqtt->disconnect();

    // 🔥 UPDATE DATABASE → JADI OUT + HITUNG
    mysqli_query($koneksi, "
        UPDATE transaksi
        SET 
            waktu_keluar = NOW(),
            durasi = TIMESTAMPDIFF(MINUTE, waktu_masuk, NOW()),
            biaya = TIMESTAMPDIFF(MINUTE, waktu_masuk, NOW()) * 200,
            status = 'OUT'
        WHERE id='$id'
    ");

} catch (Exception $e) {
    echo "MQTT ERROR: " . $e->getMessage();
}

header("Location: ../dashboard/index.php");
exit;