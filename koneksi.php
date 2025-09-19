<?php
$host = "localhost";
$user = "xiirpl3-32";
$pass = "0084026554";
$db   = "db_xiirpl3-32_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
