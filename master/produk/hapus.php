<?php
// Sertakan file koneksi
include '../../includes/koneksi.php';

// Pastikan parameter ID diterima
if (isset($_GET['id'])) {
    $id_produk = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Query DELETE
    $query = "DELETE FROM produk WHERE id_produk = '$id_produk'";
    
    if (mysqli_query($koneksi, $query)) {
        // Redirect ke halaman index dengan pesan sukses
        header("Location: index.php?status=sukses_hapus");
        exit();
    } else {
        // Redirect ke halaman index dengan pesan error
        // Catatan: Error biasanya karena produk sudah tercatat di detail_faktur (FOREIGN KEY RESTRICT)
        header("Location: index.php?status=gagal_hapus&error=" . mysqli_error($koneksi));
        exit();
    }
} else {
    // Jika ID tidak ada, kembalikan ke halaman index
    header("Location: index.php");
    exit();
}

// Tutup koneksi
mysqli_close($koneksi);
?>