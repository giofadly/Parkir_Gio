<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/koneksi.php';

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

$server = 'broker.hivemq.com';
$port   = 1883;

while (true) {

    try {

        echo "Connecting MQTT...\n";

        $clientId = 'listener-' . uniqid();
        $mqtt = new MqttClient($server, $port, $clientId);

        $settings = (new ConnectionSettings)
            ->setKeepAliveInterval(60);

        $mqtt->connect($settings, true);

        echo "MQTT Connected!\n";

        /* ================= MASUK ================= */
        $mqtt->subscribe('parking/gio/entry/rfid', function ($topic, $message) use ($koneksi, $mqtt) {

            echo "MASUK: $message\n";

            $data = json_decode($message, true);
            $id = $data['rfid'];

            $cek = mysqli_query($koneksi,"
                SELECT * FROM transaksi 
                WHERE no_kartu='$id' AND status='IN'
            ");

            if (mysqli_num_rows($cek) == 0) {

                mysqli_query($koneksi,"
                    INSERT INTO transaksi (no_kartu, jenis, waktu_masuk, status)
                    VALUES ('$id','motor',NOW(),'IN')
                ");

                echo "Data masuk\n";

                // 🔥 AUTO BUKA PALANG MASUK
                $mqtt->publish('parking/gio/entry/servo', 'OPEN', 0);
            }

        }, 0);

        /* ================= KELUAR ================= */
        $mqtt->subscribe('parking/gio/exit/rfid', function ($topic, $message) use ($koneksi, $mqtt) {

            echo "KELUAR: $message\n";

            $data = json_decode($message, true);
            $id = $data['rfid'];

            // Ambil data terakhir
            $q = mysqli_query($koneksi,"
                SELECT * FROM transaksi 
                WHERE no_kartu='$id' AND status='IN'
                ORDER BY id DESC LIMIT 1
            ");

            if ($d = mysqli_fetch_assoc($q)) {

                $waktu_masuk = $d['waktu_masuk'];
                $id_transaksi = $d['id'];

                // Hitung durasi & biaya
                $durasi = floor((time() - strtotime($waktu_masuk)) / 60);
                $biaya  = $durasi * 200;

                // Update jadi OUT langsung
                mysqli_query($koneksi,"
                    UPDATE transaksi
                    SET 
                        waktu_keluar = NOW(),
                        durasi = '$durasi',
                        biaya = '$biaya',
                        status = 'proses'
                    WHERE id='$id_transaksi'
                ");

                echo "Data keluar + bayar\n";


                echo "Servo EXIT terbuka\n";
            }

        }, 0);

        while (true) {
            $mqtt->loop(true);
        }

    } catch (Exception $e) {

        echo "ERROR: " . $e->getMessage() . "\n";
        echo "Reconnect 3 detik...\n";

        sleep(3);
    }
}