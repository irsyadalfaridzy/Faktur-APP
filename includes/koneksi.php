<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
// KOREKSI NAMA DATABASE DI SINI
$db   = "db_penjualan"; 

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>