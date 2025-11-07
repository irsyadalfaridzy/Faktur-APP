<?php
// Pastikan path koneksi Anda benar. Sesuaikan jika letak file koneksi berbeda.
include '../../includes/koneksi.php';

// Fungsi untuk membersihkan dan mengubah format Rupiah ke Float
function clean_rupiah($rupiah) {
    if (is_string($rupiah)) {
        // Hapus titik sebagai pemisah ribuan, ganti koma menjadi titik untuk desimal
        return (float) str_replace(['.', ','], ['', '.'], $rupiah);
    }
    return (float) $rupiah;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil Data Faktur Utama
    $no_faktur = isset($_POST['no_faktur']) ? mysqli_real_escape_string($koneksi, $_POST['no_faktur']) : null;
    $tgl_faktur = isset($_POST['tgl_faktur']) ? mysqli_real_escape_string($koneksi, $_POST['tgl_faktur']) : null;
    $due_date = isset($_POST['due_date']) ? mysqli_real_escape_string($koneksi, $_POST['due_date']) : null;
    $id_perusahaan = isset($_POST['id_perusahaan']) ? mysqli_real_escape_string($koneksi, $_POST['id_perusahaan']) : null;
    $id_pelanggan = isset($_POST['id_pelanggan']) ? mysqli_real_escape_string($koneksi, $_POST['id_pelanggan']) : null;
    $metode_bayar = isset($_POST['metode_bayar']) ? mysqli_real_escape_string($koneksi, $_POST['metode_bayar']) : null;
    
    // Konversi nilai uang ke format Float
    // Menggunakan 'total_sebelum_pajak' dari POST, tapi tidak digunakan di query faktur
    $subtotal = clean_rupiah(isset($_POST['total_sebelum_pajak']) ? $_POST['total_sebelum_pajak'] : 0);
    $ppn = clean_rupiah(isset($_POST['ppn']) ? $_POST['ppn'] : 0);
    $dp = clean_rupiah(isset($_POST['dp']) ? $_POST['dp'] : 0);
    $grand_total = clean_rupiah(isset($_POST['grand_total']) ? $_POST['grand_total'] : 0);

    // 2. Ambil Data Detail Produk (Harus berbentuk array)
    $id_produk = isset($_POST['id_produk']) ? $_POST['id_produk'] : [];
    $qty = isset($_POST['qty']) ? $_POST['qty'] : [];
    $price = isset($_POST['price']) ? $_POST['price'] : [];
    
    // Validasi dasar
    if (empty($no_faktur) || empty($tgl_faktur) || empty($id_pelanggan) || count($id_produk) == 0) {
        $error_msg = urlencode("Data faktur tidak lengkap (Nomor faktur, Tanggal, Pelanggan, atau Detail Produk kosong).");
        header("Location: index.php?alert=error_exception&msg=" . $error_msg);
        exit();
    }


    // =========================================================================
    // MULAI TRANSAKSI DATABASE
    // =========================================================================
    mysqli_begin_transaction($koneksi);
    $error = false;

    try {
        // A. Insert Faktur Utama (HARUS DILAKUKAN PERTAMA)
        $query_insert_faktur = "INSERT INTO faktur (no_faktur, tgl_faktur, due_date, id_perusahaan, id_pelanggan, ppn, dp, grand_total, metode_bayar) 
                                VALUES ('$no_faktur', '$tgl_faktur', '$due_date', '$id_perusahaan', '$id_pelanggan', $ppn, $dp, $grand_total, '$metode_bayar')";
        
        // PENTING: Periksa hasil query
        if (!mysqli_query($koneksi, $query_insert_faktur)) {
            throw new Exception("Gagal menyimpan data faktur utama: " . mysqli_error($koneksi));
        }

        // B. Insert Detail Faktur dan Update Stok
        for ($i = 0; $i < count($id_produk); $i++) {
            // Sanitasi dan Konversi data detail
            $prod_id = mysqli_real_escape_string($koneksi, $id_produk[$i]);
            $prod_qty = intval($qty[$i]);
            $prod_price_float = clean_rupiah($price[$i]);
            $prod_subtotal = $prod_price_float * $prod_qty;

            // 1. Insert ke detail_faktur
            $query_insert_detail = "INSERT INTO detail_faktur (no_faktur, id_produk, qty, price, subtotal) 
                                    VALUES ('$no_faktur', '$prod_id', $prod_qty, $prod_price_float, $prod_subtotal)";
            
            if (!mysqli_query($koneksi, $query_insert_detail)) {
                throw new Exception("Gagal menyimpan detail produk (no_faktur: $no_faktur, id_produk: $prod_id) di baris " . ($i + 1) . ": " . mysqli_error($koneksi));
            }

            // 2. Update Stok (Kurangi stok)
            $query_update_stock = "UPDATE produk SET stock = stock - $prod_qty WHERE id_produk = '$prod_id'";
            
            if (!mysqli_query($koneksi, $query_update_stock)) {
                throw new Exception("Gagal mengurangi stok produk untuk ID " . $prod_id . ": " . mysqli_error($koneksi));
            }
        }
        
        // Commit Transaksi jika semua berhasil
        mysqli_commit($koneksi);
        
        // Redirect Sukses
        header("Location: index.php?alert=sukses_tambah&faktur=" . urlencode($no_faktur));
        exit();

    } catch (Exception $e) {
        // Rollback Transaksi jika ada error
        mysqli_rollback($koneksi);
        // Pesan error lebih rinci yang akan muncul di index.php
        $error_msg = urlencode("TRANSAKSI GAGAL! Pesan DB: " . $e->getMessage());
        
        // Redirect Error
        header("Location: index.php?alert=error_exception&msg=" . $error_msg);
        exit();
    }
} else {
    // Jika diakses tanpa method POST
    header("Location: index.php");
    exit();
}
?>