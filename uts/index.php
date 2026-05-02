<!DOCTYPE html>
<html>
<head>
    <title>Halaman Utama</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4"> 

<?php
session_start();
include "koneksi.php";
if(!isset($_SESSION['username'])) { header("Location: login.php"); }

echo "<h2>Selamat Datang, <span class='text-primary'>".$_SESSION['username']."</span></h2>";

echo "<a href='tambah.php' class='btn btn-success btn-sm'>[+] Tambah Data Siswa</a> ";
echo "<a href='logout.php' class='btn btn-danger btn-sm'>Logout</a><br><br>";

$query = mysqli_query($koneksi, "SELECT * FROM siswa");

echo "<table class='table table-striped table-bordered'>
    <thead class='table-dark'>
        <tr>
            <th>NIS</th><th>Nama</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Aksi</th>
        </tr>
    </thead>";

while($d = mysqli_fetch_array($query)){
    echo "<tr>
        <td>".$d['nis']."</td>
        <td>".$d['nama']."</td>
        <td>".$d['nilai_tugas']."</td>
        <td>".$d['nilai_uts']."</td>
        <td>".$d['nilai_uas']."</td>
        <td>
            <a href='edit.php?id=".$d['id']."' class='btn btn-warning btn-sm'>Edit</a> 
            <a href='hapus.php?id=".$d['id']."' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus data?\")'>Hapus</a>
        </td>
    </tr>";
}
echo "</table>";
?>
</body>
</html>