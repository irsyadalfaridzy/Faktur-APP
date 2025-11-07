<?php
session_start(); // Mulai sesi

// Cek apakah pengguna sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: /faktur_app/login.php?status=belum_login"); // Ganti dengan jalur root aplikasi Anda
    exit();
}

// ... sisa kode header.php ...
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Faktur Penjualan | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css"> 
    
    <style>
        /* Gaya kustom minimal untuk layout */
        .sidebar {
            background-color: #f8f9fa; /* Warna terang untuk sidebar */
            min-height: 100vh; /* Memastikan sidebar sepanjang viewport */
            padding-top: 20px;
        }
    </style>
</head>
<body>

<header class="bg-dark text-white p-3 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h3 mb-0">Sistem Faktur Penjualan</h1>
        <small class="text-muted">Aplikasi Uji Kompetensi Programmer</small>
    </div>
    <div class="d-flex align-items-center">
    <span class="text-white me-3">Selamat Datang,  <?php echo $_SESSION['nama_lengkap']; ?></span>
    <a href="/faktur_app/logout.php" class="btn btn-sm btn-outline-light">Logout</a> 
</div>
</header>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm py-2">
    <div class="container-fluid">
        
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none">Home</a></li>
            
            <li class="breadcrumb-item active" aria-current="page">
                <?php 
                // Jika variabel $page_title sudah didefinisikan (di setiap file konten)
                if (isset($page_title)) {
                    echo $page_title;
                } else {
                    // Default jika tidak ada $page_title
                    echo 'Dashboard'; 
                }
                ?>
            </li>
        </ol>
        </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 sidebar">
    <h5 class="mb-3">Menu</h5>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link active" href="/faktur_app/index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li class="nav-item">
            <h6 class="mt-3 text-secondary">MASTER DATA</h6>
        </li>
        <li class="nav-item"><a class="nav-link" href="/faktur_app/master/perusahaan/index.php"><i class="fas fa-building"></i> Data Perusahaan</a></li>
        <li class="nav-item"><a class="nav-link" href="/faktur_app/master/pelanggan/index.php"><i class="fas fa-users"></i> Data Pelanggan</a></li>
        <li class="nav-item"><a class="nav-link" href="/faktur_app/master/produk/index.php"><i class="fas fa-box"></i> Data Produk</a></li>
        <li class="nav-item">
            <h6 class="mt-3 text-secondary">TRANSAKSI</h6>
        </li>
        <li class="nav-item"><a class="nav-link" href="/faktur_app/transaksi/faktur/index.php"><i class="fas fa-file-invoice"></i> Faktur Penjualan</a></li>
    </ul>
</div>

        <main class="col-md-9 p-4">
            <h4></h4>
            <hr>