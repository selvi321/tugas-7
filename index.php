<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
}
include "koneksi.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Alumni</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, navy, #ccc);
            color: white;
            text-align: center;
        }
        .container {
            width: 90%;
            margin: auto;
            background: rgba(0, 0, 50, 0.7);
            padding: 20px;
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid white;
            padding: 8px;
        }
        .btn, .btn-edit, .btn-hapus {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
        }
        .btn { background: navy; }
        .btn-edit { background: darkgreen; }
        .btn-hapus { background: darkred; }
        .btn:hover, .btn-edit:hover, .btn-hapus:hover { opacity: 0.8; }
    </style>
</head>
<body>
<div class="container">
    <h2>Data Alumni</h2>
    <a href="tambah.php" class="btn">Tambah Data</a> | 
    <a href="logout.php" class="btn">Logout</a>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Angkatan</th>
            <th>Jurusan</th>
            <th>Pekerjaan</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no=1;
        $sql = mysqli_query($koneksi, "SELECT * FROM alumni");
        while ($d = mysqli_fetch_array($sql)) {
            echo "<tr>
                    <td>$no</td>
                    <td>$d[nama]</td>
                    <td>$d[angkatan]</td>
                    <td>$d[jurusan]</td>
                    <td>$d[pekerjaan]</td>
                    <td>$d[alamat]</td>
                    <td>
                        <a href='edit.php?id=$d[id_alumni]' class='btn-edit'>Edit</a>
                        <a href='hapus.php?id=$d[id_alumni]' class='btn-hapus' onclick=\"return confirm('Yakin hapus?')\">Hapus</a>
                    </td>
                  </tr>";
            $no++;
        }
        ?>
    </table>
</div>
</body>
</html>
