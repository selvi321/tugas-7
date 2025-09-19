<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$q = mysqli_query($koneksi, "SELECT * FROM login WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_array($q);

if ($data) {
    $_SESSION['username'] = $username;
    header("location:index.php");
} else {
    echo "<script>alert('Login gagal!'); window.location='login.php';</script>";
}
?>
