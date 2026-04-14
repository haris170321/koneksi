<?php
$host = "localhost";
$user = "root";
$passwoard = "";
$database = "db_kampus";

$con = mysqli_connect($host, $user, $passwoard, $database);

if (!$conn){
    die("koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi berhasil!";
?>