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
// Sesuai dengan nama input di form.php pelanggan
$perusahaan_cust = mysqli_real_escape_string($koneksi, $_POST['perusahaan_cust']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

// Cek apakah ada ID (mode EDIT)
$id_pelanggan = isset($_POST['id_pelanggan']) ? mysqli_real_escape_string($koneksi, $_POST['id_pelanggan']) : '';

// =========================================================
// 2. TENTUKAN QUERY (INSERT atau UPDATE)
// =========================================================
if (!empty($id_pelanggan)) {
    // Mode UPDATE (Edit Data Lama)
    $query = "UPDATE pelanggan SET 
                perusahaan_cust = '$perusahaan_cust', 
                alamat = '$alamat' 
              WHERE id_pelanggan = '$id_pelanggan'";
    $action_status = "diperbarui";
} else {
    // Mode INSERT (Tambah Data Baru)
    $query = "INSERT INTO pelanggan (perusahaan_cust, alamat) 
              VALUES ('$perusahaan_cust', '$alamat')";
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