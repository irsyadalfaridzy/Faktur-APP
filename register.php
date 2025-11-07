<?php 
// Pastikan tabel 'users' sudah ada di database Anda
include 'includes/koneksi.php'; 
session_start(); 
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sistem Faktur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .register-container { max-width: 450px; margin-top: 50px; }
    </style>
</head>
<body>

<div class="container register-container">
    <div class="card shadow-lg">
    <div class="card-header bg-dark text-white text-center"> 
        <h4>Registrasi Pengguna Baru</h4>
    </div>
    </div>
            
            <?php 
            // Area Notifikasi
            if (isset($_GET['status']) && $_GET['status'] == 'sukses_register') {
                echo '<div class="alert alert-success">Registrasi berhasil! Silakan login.</div>';
            } elseif (isset($_GET['status']) && $_GET['status'] == 'gagal_register') {
                echo '<div class="alert alert-danger">Registrasi gagal. Coba lagi.</div>';
            } elseif (isset($_GET['status']) && $_GET['status'] == 'username_ada') {
                echo '<div class="alert alert-warning">Username sudah digunakan.</div>';
            }
            ?>

            <form action="auth.php" method="POST">
                <input type="hidden" name="action" value="register">
                
                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success"><i class="fas fa-user-plus"></i> Daftar</button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>