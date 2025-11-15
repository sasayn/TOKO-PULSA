<?php
$host  = "localhost";
$users = "root";
$pass  = "";
$db    = "jual_pulsa";

$koneksi = mysqli_connect($host, $users, $pass, $db);

// Periksa koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
