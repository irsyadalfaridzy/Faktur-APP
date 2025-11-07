<?php 
// PENTING: Jalur include menggunakan 'includes/...' 
$page_title = "Dashboard Utama Aplikasi"; 
include 'includes/koneksi.php'; 
include 'includes/header.php'; 

// =========================================================
// QUERY UNTUK MENGHITUNG STATISTIK (Wajib untuk 4 Cards)
// =========================================================
$total_perusahaan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM perusahaan"))['total'];
$total_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk"))['total'];
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pelanggan"))['total'];
$total_faktur = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM faktur"))['total'];
?>

<h2 class="mb-4">Ringkasan Sistem</h2>
<hr>

<div class="row">

    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white shadow">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto"><i class="fas fa-building fa-2x"></i></div>
                    <div class="col">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Perusahaan</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo $total_perusahaan; ?></div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-danger border-0 text-white-50 small">
                 <a href="master/perusahaan/index.php" class="text-white-50 text-decoration-none">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white shadow">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto"><i class="fas fa-users fa-2x"></i></div>
                    <div class="col">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Pelanggan</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo $total_pelanggan; ?></div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-success border-0 text-white-50 small">
                 <a href="master/pelanggan/index.php" class="text-white-50 text-decoration-none">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white shadow">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto"><i class="fas fa-box fa-2x"></i></div>
                    <div class="col">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Produk</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo $total_produk; ?></div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-info border-0 text-white-50 small">
                 <a href="master/produk/index.php" class="text-white-50 text-decoration-none">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white shadow">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto"><i class="fas fa-file-invoice fa-2x"></i></div>
                    <div class="col">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Faktur Dibuat</div>
                        <div class="h5 mb-0 font-weight-bold"><?php echo $total_faktur; ?></div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-warning border-0 text-white-50 small">
                <a href="transaksi/faktur/index.php" class="text-white-50 text-decoration-none">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-header bg-secondary text-white">
        <h6 class="m-0 font-weight-bold">Informasi Proyek</h6>
    </div>
    <div class="card-body">
        <p>Aplikasi Sistem Faktur Penjualan ini dikembangkan sebagai bagian dari Uji Kompetensi Programmer.</p>
    </div>
</div>

<?php 
include 'includes/footer.php'; 
?>