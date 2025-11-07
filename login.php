<?php 
// PASTIKAN TIDAK ADA INCLUDE header.php DI SINI
include 'includes/koneksi.php'; // Hanya koneksi database yang diperlukan

// Jika pengguna sudah login, arahkan ke dashboard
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
    <title>Login - Sistem Faktur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 100px; }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card shadow-lg">
    <div class="card-header bg-dark text-white text-center"> 
        <h4>Login Admin Faktur</h4>
    </div>
    </div>
            
            <?php 
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'gagal') {
                    echo '<div class="alert alert-danger">Username atau password salah!</div>';
                } elseif ($_GET['status'] == 'logout') {
                    echo '<div class="alert alert-success">Anda telah berhasil logout.</div>';
                } elseif ($_GET['status'] == 'belum_login') {
                    echo '<div class="alert alert-warning">Anda harus login untuk mengakses halaman tersebut.</div>';
                }
            }
            ?>

            <form action="auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Masuk</button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>