<?php
// Sertakan koneksi database
include '../../includes/koneksi.php';

// Pastikan skrip hanya diproses saat ada data POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit();
}

// =========================================================
// 1. AMBIL DATA DARI FORMULIR DAN SANITASI
// =========================================================
$nama_perusahaan = mysqli_real_escape_string($koneksi, $_POST['nama_perusahaan']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$no_telp = mysqli_real_escape_string($koneksi, $_POST['no_telp']);

// Cek apakah ada ID (mode EDIT)
$id_perusahaan = isset($_POST['id_perusahaan']) ? mysqli_real_escape_string($koneksi, $_POST['id_perusahaan']) : '';

// =========================================================
// 2. TENTUKAN QUERY (INSERT atau UPDATE)
// =========================================================
if (!empty($id_perusahaan)) {
    // Mode UPDATE (Edit Data Lama)
    $query = "UPDATE perusahaan SET 
                nama_perusahaan = '$nama_perusahaan', 
                alamat = '$alamat', 
                no_telp = '$no_telp' 
              WHERE id_perusahaan = '$id_perusahaan'";
    $action_status = "diperbarui";
} else {
    // Mode INSERT (Tambah Data Baru)
    $query = "INSERT INTO perusahaan (nama_perusahaan, alamat, no_telp) 
              VALUES ('$nama_perusahaan', '$alamat', '$no_telp')";
    $action_status = "ditambahkan";
}

// =========================================================
// 3. EKSEKUSI QUERY DAN REDIRECT
// =========================================================
if (mysqli_query($koneksi, $query)) {
    $status_redirect = "sukses&action=" . $action_status;
} else {
    $status_redirect = "gagal&error=" . urlencode(mysqli_error($koneksi));
}

// Tutup koneksi dan redirect ke halaman daftar (index.php)
mysqli_close($koneksi);
header("Location: index.php?status=" . $status_redirect);
exit();
?>