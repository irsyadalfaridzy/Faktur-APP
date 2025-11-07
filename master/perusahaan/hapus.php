<?php
// Sertakan koneksi database
include '../../includes/koneksi.php';

// Pastikan ID diterima dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

// Ambil dan sanitasi ID
$id_perusahaan = mysqli_real_escape_string($koneksi, $_GET['id']);

// Query DELETE
$query = "DELETE FROM perusahaan WHERE id_perusahaan = '$id_perusahaan'";

// Eksekusi Query dan Redirect
if (mysqli_query($koneksi, $query)) {
    $status_redirect = "sukses&action=dihapus";
} else {
    $status_redirect = "gagal&error=" . urlencode(mysqli_error($koneksi));
}

// Tutup koneksi dan redirect
mysqli_close($koneksi);
header("Location: index.php?status=" . $status_redirect);
exit();
?>