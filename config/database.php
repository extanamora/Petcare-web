<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "namadatabase_3615";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Mengecek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>
