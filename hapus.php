<?php
include "koneksi.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM alumni WHERE id_alumni='$id'");
header("location:index.php");
?>
