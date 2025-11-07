<?php 
// KOREKSI JALUR: Dua lompatan ke includes
include '../../includes/koneksi.php';

// Pastikan no_faktur ada di URL
if (!isset($_GET['no_faktur'])) {
    die("Nomor Faktur tidak ditemukan.");
}

$no_faktur = mysqli_real_escape_string($koneksi, $_GET['no_faktur']);

// 1. Ambil data faktur utama, pelanggan, dan perusahaan penerbit
// Menggunakan kolom: f.sub_total, p.telp_pelanggan, prsh.alamat, prsh.no_telp (sesuai struktur DB Anda)
$query_faktur = "SELECT 
                    f.*, 
                    f.sub_total,
                    p.perusahaan_cust, 
                    p.alamat AS alamat_cust, 
                    p.telp_pelanggan AS telepon, 
                    prsh.nama_perusahaan, 
                    prsh.alamat AS alamat_perusahaan, 
                    prsh.no_telp AS telp_perusahaan 
                 FROM faktur f
                 JOIN pelanggan p ON f.id_pelanggan = p.id_pelanggan
                 JOIN perusahaan prsh ON f.id_perusahaan = prsh.id_perusahaan
                 WHERE f.no_faktur = '$no_faktur'";
                 
$result_faktur = mysqli_query($koneksi, $query_faktur);

if (!$result_faktur) {
    die("Query Faktur Gagal: " . mysqli_error($koneksi));
}

$data_faktur = mysqli_fetch_assoc($result_faktur);

if (!$data_faktur) {
    die("Faktur dengan nomor $no_faktur tidak ditemukan.");
}

// 2. Ambil data detail produk
$query_detail = "SELECT 
                    df.qty, 
                    df.price, 
                    df.subtotal, 
                    pr.nama_produk 
                 FROM detail_faktur df
                 JOIN produk pr ON df.id_produk = pr.id_produk
                 WHERE df.no_faktur = '$no_faktur'";
$result_detail = mysqli_query($koneksi, $query_detail);

// Format Tanggal dan Total
$tgl_faktur_format = date('d F Y', strtotime($data_faktur['tgl_faktur']));
$grand_total_format = number_format($data_faktur['grand_total'], 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Faktur #<?php echo $no_faktur; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Styling khusus untuk cetak */
        body { margin: 20px; font-size: 14px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); }
        .invoice-header h2 { font-weight: bold; }
        .invoice-info { margin-bottom: 25px; }
        .invoice-table th, .invoice-table td { padding: 8px; border: 1px solid #dee2e6; }
        .no-print { margin-top: 20px; text-align: center; }

        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="invoice-box">
    
    <div class="row invoice-header border-bottom mb-3 pb-3">
        <div class="col-8">
            <h2><?php echo htmlspecialchars($data_faktur['nama_perusahaan']); ?></h2>
            <p class="mb-0">Alamat: <?php echo htmlspecialchars($data_faktur['alamat_perusahaan']); ?></p>
            <p>Telp: <?php echo htmlspecialchars($data_faktur['telp_perusahaan']); ?> 
            <?php 
            // Kolom email diabaikan karena tidak ada di tabel perusahaan Anda.
            ?>
            </p>
        </div>
        <div class="col-4 text-end">
            <h1 class="text-primary">FAKTUR</h1>
        </div>
    </div>

    <div class="row invoice-info mb-4">
        <div class="col-6">
            <strong class="text-primary">Kepada Yth:</strong><br>
            <strong><?php echo htmlspecialchars($data_faktur['perusahaan_cust']); ?></strong><br>
            <?php echo htmlspecialchars($data_faktur['alamat_cust']); ?><br>
            Telp: <?php echo htmlspecialchars($data_faktur['telepon']); ?>
        </div>
        <div class="col-6 text-end">
            <strong>Nomor Faktur:</strong> #<?php echo $data_faktur['no_faktur']; ?><br>
            <strong>Tanggal:</strong> <?php echo $tgl_faktur_format; ?><br>
            <strong>Jatuh Tempo:</strong> <?php echo date('d F Y', strtotime($data_faktur['due_date'])); ?>
        </div>
    </div>

    <table class="table table-sm invoice-table">
        <thead class="table-primary">
            <tr>
                <th>No.</th>
                <th>Nama Produk</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Harga Satuan (Rp)</th>
                <th class="text-end">Sub Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            while ($detail = mysqli_fetch_assoc($result_detail)): 
                $sub_total_format = number_format($detail['subtotal'], 2, ',', '.');
                $price_satuan_format = number_format($detail['price'], 2, ',', '.');
            ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($detail['nama_produk']); ?></td>
                <td class="text-end"><?php echo $detail['qty']; ?></td>
                <td class="text-end"><?php echo $price_satuan_format; ?></td>
                <td class="text-end"><?php echo $sub_total_format; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end">Total Sebelum Pajak</td>
                <td class="text-end"><?php 
                echo number_format($data_faktur['sub_total'], 2, ',', '.'); 
                ?></td>
            </tr>
            <tr>
                <td colspan="4" class="text-end">PPN (<?php echo $data_faktur['ppn']; ?>%)</td>
                <td class="text-end"><?php 
                // Hitung PPN: (Grand Total + DP) - Sub Total
                $nilai_ppn = $data_faktur['grand_total'] - $data_faktur['sub_total'] + $data_faktur['dp'];
                echo number_format($nilai_ppn, 2, ',', '.'); 
                ?></td>
            </tr>
            <tr>
                <td colspan="4" class="text-end">DP/Uang Muka</td>
                <td class="text-end">(<?php echo number_format($data_faktur['dp'], 2, ',', '.'); ?>)</td>
            </tr>
            <tr>
                <td colspan="4" class="text-end fw-bold">GRAND TOTAL</td>
                <td class="text-end fw-bold table-warning"><?php echo $grand_total_format; ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="row mt-5">
        <div class="col-6">
            Hormat Kami,<br><br><br>
            (.................................)
        </div>
        <div class="col-6 text-end">
            Penerima,<br><br><br>
            (.................................)
        </div>
    </div>

</div>

<div class="no-print">
    <button onclick="window.print()" class="btn btn-primary me-2"><i class="fas fa-print"></i> Cetak Faktur</button>
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

</body>
</html>