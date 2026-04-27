<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$data = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($data) > 0){
    $_SESSION['login'] = true;
    header("Location: ../dashboard/index.php");
} else {
    echo "<script>alert('Login gagal');window.location='login.php';</script>";
}
?>