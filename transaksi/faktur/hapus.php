<?php
// Pastikan koneksi ke database di-include
include '../../includes/koneksi.php';

// Cek apakah 'no_faktur' ada di URL
if (!isset($_GET['no_faktur'])) {
    header("Location: index.php?alert=error");
    exit();
}

// Amankan input dari URL
$no_faktur = mysqli_real_escape_string($koneksi, $_GET['no_faktur']);

// --- 1. AMBIL DETAIL PRODUK UNTUK DIKEMBALIKAN STOKNYA ---
$query_detail = "SELECT id_produk, qty FROM detail_faktur WHERE no_faktur = '$no_faktur'";
$result_detail = mysqli_query($koneksi, $query_detail);

// Cek jika query detail faktur gagal
if (!$result_detail) {
    die("FATAL ERROR (Query Detail Gagal): " . mysqli_error($koneksi));
}

// Mulai Transaksi (Penting agar semua query berhasil atau gagal bersamaan)
mysqli_begin_transaction($koneksi);

$success = true;

try {
    // --- 2. KEMBALIKAN STOK PRODUK ---
    if (mysqli_num_rows($result_detail) > 0) {
        mysqli_data_seek($result_detail, 0); 
        
        while ($detail = mysqli_fetch_assoc($result_detail)) {
            $id_produk = $detail['id_produk'];
            $qty = $detail['qty'];

            // !!! KOREKSI FINAL: Menggunakan 'stock' (semuanya huruf kecil)
            $query_update_stok = "UPDATE produk SET stock = stock + $qty WHERE id_produk = '$id_produk'";
            $result_update_stok = mysqli_query($koneksi, $query_update_stok);

            if (!$result_update_stok) {
                $success = false;
                throw new Exception("Gagal update stock produk untuk ID $id_produk: " . mysqli_error($koneksi));
            }
        }
    }
    
    if ($success) {
        // --- 3. HAPUS DETAIL FAKTUR ---
        $query_delete_detail = "DELETE FROM detail_faktur WHERE no_faktur = '$no_faktur'";
        $result_delete_detail = mysqli_query($koneksi, $query_delete_detail);

        if (!$result_delete_detail) {
            $success = false;
            throw new Exception("Gagal menghapus detail faktur: " . mysqli_error($koneksi));
        }
    }

    if ($success) {
        // --- 4. HAPUS FAKTUR UTAMA ---
        $query_delete_faktur = "DELETE FROM faktur WHERE no_faktur = '$no_faktur'";
        $result_delete_faktur = mysqli_query($koneksi, $query_delete_faktur);

        if (!$result_delete_faktur) {
            $success = false;
            throw new Exception("Gagal menghapus faktur utama: " . mysqli_error($koneksi));
        }
    }

    // --- 5. COMMIT/ROLLBACK TRANSAKSI ---
    if ($success) {
        mysqli_commit($koneksi);
        $alert_message = "success_delete"; // Faktur berhasil dihapus dan stock dikembalikan
    } else {
        mysqli_rollback($koneksi);
        $alert_message = "error_rollback"; 
    }

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    
    // Matikan debugging fatal error agar redirect berfungsi
    // die("<h3>FATAL ROLLBACK ERROR</h3>" . $e->getMessage() . "<br>Faktur: " . $no_faktur);
    
    $alert_message = "error_exception"; 
}

// Tutup koneksi
mysqli_close($koneksi);

// Redirect kembali ke halaman index dengan pesan alert
header("Location: index.php?alert=$alert_message");
exit();
?>