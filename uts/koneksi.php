<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "akademik";

$koneksi = mysqli_connect($hostname, $username, $password, $database) or die("Koneksi ke MySQL gagal");
?>