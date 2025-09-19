<?php
include "koneksi.php";
$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni='$id'");
$d = mysqli_fetch_array($q);

if ($_POST) {
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];
    $pekerjaan = $_POST['pekerjaan'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "UPDATE alumni SET 
        nama='$nama', angkatan='$angkatan', jurusan='$jurusan',
        pekerjaan='$pekerjaan', alamat='$alamat' WHERE id_alumni='$id'");

    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Alumni</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, navy, #ccc);
            color: white;
            text-align: center;
        }
        .container {
            width: 40%;
            margin: 50px auto;
            background: rgba(0, 0, 50, 0.7);
            padding: 20px;
            border-radius: 10px;
        }
        input, button {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: none;
            border-radius: 5px;
        }
        input { background: #f0f0f0; color: black; }
        button { background: navy; color: white; cursor: pointer; }
        button:hover { background: #333; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Alumni</h2>
    <form method="post">
        <input type="text" name="nama" value="<?= $d['nama'] ?>" required><br>
        <input type="number" name="angkatan" value="<?= $d['angkatan'] ?>" required><br>
        <input type="text" name="jurusan" value="<?= $d['jurusan'] ?>" required><br>
        <input type="text" name="pekerjaan" value="<?= $d['pekerjaan'] ?>"><br>
        <input type="text" name="alamat" value="<?= $d['alamat'] ?>"><br>
        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>
