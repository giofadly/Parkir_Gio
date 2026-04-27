<?php
session_start();
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Parkir</title>

<style>
body {
    font-family: 'Segoe UI';
    background: linear-gradient(135deg,#0f172a,#1e293b);
    color: white;
    padding: 20px;
}

/* HEADER */
.header {
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}

/* CARD */
.card {
    background: rgb(51, 51, 231);
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
}

/* TABLE */
table {
    width:100%;
    border-collapse:collapse;
}

th {
    background:#1e293b;
    padding:10px;
}

td {
    padding:10px;
    border-bottom:1px solid rgba(7, 71, 167, 0.1);
}

/* BUTTON */
.btn {
    background:#22c55e;
    padding:6px 12px;
    border-radius:8px;
    color:white;
    text-decoration:none;
}

.btn:hover {
    background:#16a34a;
}

.btn-danger {
    background:red;
}

/* STATUS */
.status-in {color:#22c55e;}
.status-wait {color:orange;}
.status-out {color:#3b82f6;}
</style>
</head>

<body>

<div class="header">
    <h2>Dashboard Parkir</h2>
    <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
</div>

<!-- ================= CHECKIN ================= -->
<div class="card">
<h3>Checkin</h3>

<table>
<tr>
<th>ID Card</th>
<th>Jenis</th>
<th>Waktu Masuk</th>
</tr>

<?php
$data_in = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE status='IN'");
while($d=mysqli_fetch_array($data_in)){
?>
<tr>
<td><?= $d['no_kartu'] ?></td>
<td><?= $d['jenis'] ?></td>
<td><?= $d['waktu_masuk'] ?></td>
<td>
</td>
</tr>
<?php } ?>

</table>
</div>

<!-- ================= CHECKOUT ================= -->
<div class="card">
<h3>Checkout (Belum Bayar)</h3>

<table>
<tr>
<th>ID Card</th>
<th>Masuk</th>
<th>Aksi</th>
</tr>

<?php
$data_out = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE status='PROSES'");
while($d=mysqli_fetch_array($data_out)){
?>
<tr>
<td><?= $d['no_kartu'] ?></td>
<td><?= $d['waktu_masuk'] ?></td>
<td>
<a class="btn"
href="../mqtt/mqttpublish.php?topic=parking/gio/exit/servo&msg=OPEN&id=<?= $d['id']; ?>">
Buka Palang
</a>
</td>
</tr>
<?php } ?>

</table>
</div>

<!-- ================= HISTORY ================= -->
<div class="card">
<h3>History</h3>

<table>
<tr>
<th>ID Card</th>
<th>Masuk</th>
<th>Keluar</th>
<th>Durasi</th>
<th>Biaya</th>
<th>Status</th>
</tr>

<?php
$data_hist = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE status='OUT'");
while($d=mysqli_fetch_array($data_hist)){
?>
<tr>
<td><?= $d['no_kartu'] ?></td>
<td><?= $d['waktu_masuk'] ?></td>
<td><?= $d['waktu_keluar'] ?></td>
<td><?= $d['durasi'] ?> menit</td>
<td>Rp <?= number_format($d['biaya']) ?></td>
<td class="status-out">SELESAI</td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>