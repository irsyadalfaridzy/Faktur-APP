<?php // HARUS DIMULAI SEJAK BARIS 1, KARAKTER 1. TIDAK ADA SPASI SEBELUMNYA.

// Mulai sesi
session_start(); 

// Hapus semua variabel sesi
session_unset(); 

// Hancurkan sesi
session_destroy(); 

// Redirect ke halaman login
header("Location: login.php?status=logout"); 
exit();

// TIDAK ADA APAPUN DI BAWAH BLOK PHP INI
?>