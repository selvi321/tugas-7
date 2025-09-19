<?php
include "koneksi.php";
if ($_POST) {
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];
    $pekerjaan = $_POST['pekerjaan'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "INSERT INTO alumni (nama, angkatan, jurusan, pekerjaan, alamat) 
    VALUES ('$nama','$angkatan','$jurusan','$pekerjaan','$alamat')");

    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alumni</title>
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
    <h2>Tambah Alumni</h2>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama" required><br>
        <input type="number" name="angkatan" placeholder="Angkatan" required><br>
        <input type="text" name="jurusan" placeholder="Jurusan" required><br>
        <input type="text" name="pekerjaan" placeholder="Pekerjaan"><br>
<?php
include "koneksi.php";
if ($_POST) {
    $nama = $_POST['nama'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];
    $pekerjaan = $_POST['pekerjaan'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "INSERT INTO alumni (nama, angkatan, jurusan, pekerjaan, alamat) 
    VALUES ('$nama','$angkatan','$jurusan','$pekerjaan','$alamat')");

    header("location:index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alumni</title>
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
    <h2>Tambah Alumni</h2>
    <form method="post">
        <input type="text" name="nama" placeholder="Nama" required><br>
        <input type="number" name="angkatan" placeholder="Angkatan" required><br>
        <input type="text" name="jurusan" placeholder="Jurusan" required><br>
        <input type="text" name="pekerjaan" placeholder="Pekerjaan"><br>
        <input type="text" name="alamat" placeholder="Alamat"><br>
        <button type="submit">Simpan</button>
    </form>
</div>
</body>
</html>
        <input type="text" name="alamat" placeholder="Alamat"><br>
        <button type="submit">Simpan</button>
    </form>
</div>
</body>
</html>
