<?php // HARUS DIMULAI SEJAK BARIS 1, KARAKTER 1

include 'includes/koneksi.php';
session_start();

// ... Logika Login dan Register ...

// =========================================================
// LOGIKA LOGOUT
// =========================================================
if ($action == 'logout') {
    // ... kode logout ...
    header("Location: login.php?status=logout");
    exit();
}
// ...

$action = $_POST['action'];

// =========================================================
// LOGIKA REGISTRASI
// =========================================================
if ($action == 'register') {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password_plain = $_POST['password']; // Password plain

    // 1. Cek apakah username sudah ada
    $check_query = "SELECT id FROM users WHERE username = '$username'";
    $check_result = mysqli_query($koneksi, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Username sudah ada
        header("Location: register.php?status=username_ada");
        exit();
    }

    // 2. Hash password sebelum disimpan
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

    // 3. Simpan data ke tabel 'users'
    $insert_query = "INSERT INTO users (nama_lengkap, username, password) 
                     VALUES ('$nama_lengkap', '$username', '$password_hashed')";

    if (mysqli_query($koneksi, $insert_query)) {
        header("Location: login.php?status=sukses_register");
    } else {
        header("Location: register.php?status=gagal_register");
    }
    exit();
}

// =========================================================
// LOGIKA LOGIN
// =========================================================
if ($action == 'login') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password_plain = $_POST['password'];

    // 1. Ambil data user berdasarkan username
    $query = "SELECT id, nama_lengkap, username, password FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    if ($data = mysqli_fetch_assoc($result)) {
        // 2. Verifikasi password hash
        if (password_verify($password_plain, $data['password'])) {
            
            // Password cocok, buat sesi
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['nama_lengkap'] = $data['nama_lengkap'];

            header("Location: index.php"); // Arahkan ke dashboard
            exit();

        } else {
            // Password tidak cocok
            header("Location: login.php?status=gagal");
            exit();
        }
    } else {
        // Username tidak ditemukan
        header("Location: login.php?status=gagal");
        exit();
    }
}

// =========================================================
// LOGIKA LOGOUT
// =========================================================
if ($action == 'logout') {
    // Hapus semua variabel sesi
    session_unset();
    // Hancurkan sesi
    session_destroy();
    header("Location: login.php?status=logout");
    exit();
}

mysqli_close($koneksi);
?>