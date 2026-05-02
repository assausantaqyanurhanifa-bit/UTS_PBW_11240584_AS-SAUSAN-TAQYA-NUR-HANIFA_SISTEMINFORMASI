<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['pass'];

$query = "SELECT * FROM user WHERE username = '$username'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($hasil);

if ($password == $data['password']) {
    $_SESSION['hakakses'] = $data['hakakses'];
    $_SESSION['username'] = $data['username'];
    header("Location: index.php"); 
} else {
    echo "<h1>Login Gagal</h1><a href='login.php'>Kembali</a>";
}
?>