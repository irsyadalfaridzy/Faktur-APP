<?php 
$page_title = "Edit Faktur Penjualan"; 
include '../../includes/koneksi.php';
include '../../includes/header.php';

// Cek apakah no_faktur diberikan
if (!isset($_GET['no_faktur']) || empty($_GET['no_faktur'])) {
    header("Location: index.php?alert=error_exception&msg=" . urlencode("Nomor Faktur tidak ditemukan."));
    exit();
}

$no_faktur = mysqli_real_escape_string($koneksi, $_GET['no_faktur']);

// 1. Ambil Data Faktur Utama
$query_faktur = "SELECT * FROM faktur WHERE no_faktur = '$no_faktur'";
$result_faktur = mysqli_query($koneksi, $query_faktur);

if (mysqli_num_rows($result_faktur) == 0) {
    header("Location: index.php?alert=error_exception&msg=" . urlencode("Faktur $no_faktur tidak ditemukan."));
    exit();
}
$faktur = mysqli_fetch_assoc($result_faktur);

// 2. Ambil Data Detail Faktur
// Perhatikan, JOIN dengan tabel produk untuk mendapatkan 'nama_produk' dan 'stock'
$query_detail = "SELECT df.*, p.nama_produk, p.stock
                 FROM detail_faktur df
                 JOIN produk p ON df.id_produk = p.id_produk
                 WHERE df.no_faktur = '$no_faktur'";
$result_detail = mysqli_query($koneksi, $query_detail);

$details = [];
while ($row = mysqli_fetch_assoc($result_detail)) {
    $details[] = $row;
}

// 3. Ambil Data Master untuk dropdown
$query_perusahaan = "SELECT id_perusahaan, nama_perusahaan FROM perusahaan ORDER BY nama_perusahaan ASC";
$result_perusahaan = mysqli_query($koneksi, $query_perusahaan);

$query_pelanggan = "SELECT id_pelanggan, perusahaan_cust FROM pelanggan ORDER BY perusahaan_cust ASC";
$result_pelanggan = mysqli_query($koneksi, $query_pelanggan);

// Ambil semua produk, termasuk harga dan stok
$query_produk = "SELECT id_produk, nama_produk, price, stock FROM produk ORDER BY nama_produk ASC";
$result_produk = mysqli_query($koneksi, $query_produk);

// Fungsi untuk format angka ke Rupiah dengan koma desimal
function format_rupiah($angka) {
    return number_format($angka, 2, ',', '.');
}
?>
<div class="card shadow mb-4">
    <div class="card-header bg-warning text-white">
        <h5 class="m-0"><i class="fas fa-edit"></i> Edit Faktur Penjualan: <?php echo htmlspecialchars($no_faktur); ?></h5>
    </div>
    <div class="card-body">

        <?php 
        // Notifikasi error dari proses_edit.php
        if (isset($_GET['alert']) && $_GET['alert'] == 'error_exception') {
            $error_msg = isset($_GET['msg']) ? htmlspecialchars(urldecode($_GET['msg'])) : 'Gagal menyimpan. Terjadi kesalahan saat memproses data.';
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <i class="fas fa-exclamation-triangle me-1"></i> Gagal! Perubahan dibatalkan. Pesan: '.$error_msg.'
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
        ?>

        <form id="fakturForm" action="proses_edit.php" method="POST">
            
            <input type="hidden" name="no_faktur_lama" value="<?php echo htmlspecialchars($faktur['no_faktur']); ?>">

            <div class="row mb-4">
                <div class="col-md-4">
                    <label for="no_faktur" class="form-label">No. Faktur</label>
                    <input type="text" class="form-control" id="no_faktur" name="no_faktur" value="<?php echo htmlspecialchars($faktur['no_faktur']); ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="tgl_faktur" class="form-label">Tanggal Faktur</label>
                    <input type="date" class="form-control" id="tgl_faktur" name="tgl_faktur" value="<?php echo htmlspecialchars($faktur['tgl_faktur']); ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="due_date" class="form-label">Jatuh Tempo</label>
                    <input type="date" class="form-control" id="due_date" name="due_date" value="<?php echo htmlspecialchars($faktur['due_date']); ?>" required>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="id_perusahaan" class="form-label">Perusahaan Penerbit</label>
                    <select class="form-select" id="id_perusahaan" name="id_perusahaan" required>
                        <option value="">Pilih Perusahaan</option>
                        <?php while($p = mysqli_fetch_assoc($result_perusahaan)): ?>
                            <option value="<?php echo $p['id_perusahaan']; ?>" 
                                <?php echo ($p['id_perusahaan'] == $faktur['id_perusahaan']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['nama_perusahaan']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="id_pelanggan" class="form-label">Pelanggan (Perusahaan)</label>
                    <select class="form-select" id="id_pelanggan" name="id_pelanggan" required>
                        <option value="">Pilih Pelanggan</option>
                        <?php // Reset pointer pelanggan
                        mysqli_data_seek($result_pelanggan, 0); 
                        while($c = mysqli_fetch_assoc($result_pelanggan)): ?>
                            <option value="<?php echo $c['id_pelanggan']; ?>"
                                <?php echo ($c['id_pelanggan'] == $faktur['id_pelanggan']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['perusahaan_cust']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <hr>
            <h6 class="mb-3"><i class="fas fa-box-open"></i> Detail Produk</h6>
            
            <div id="product-list">
                <?php 
                // Loop untuk menampilkan detail faktur lama
                foreach ($details as $index => $detail): 
                    $current_id = "row-" . ($index + 1);
                ?>
                <div class="row g-3 mb-2 product-row" id="<?php echo $current_id; ?>">
                    <div class="col-md-5">
                        <label class="form-label">Produk</label>
                        <select class="form-select product-select" name="id_produk[]" required>
                            <option value="">Pilih Produk</option>
                            <?php 
                            // Set pointer result_produk kembali ke awal untuk loop baru
                            mysqli_data_seek($result_produk, 0); 
                            while($prod = mysqli_fetch_assoc($result_produk)): 
                                // Stok yang tersedia = Stok saat ini + Qty yang sudah ada di faktur ini (untuk produk yang sama)
                                $available_stock = ($prod['id_produk'] == $detail['id_produk']) ? 
                                                    ($prod['stock'] + $detail['qty']) : 
                                                    $prod['stock'];

                                $display_name = htmlspecialchars($prod['nama_produk']) . " (Stok Tersedia: " . $available_stock . ")";
                            ?>
                                <option value="<?php echo $prod['id_produk']; ?>" 
                                        data-price="<?php echo $prod['price']; ?>"
                                        data-stock="<?php echo $available_stock; ?>"
                                        <?php echo ($prod['id_produk'] == $detail['id_produk']) ? 'selected' : ''; ?>>
                                    <?php echo $display_name; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Harga Satuan (Rp)</label>
                        <input type="text" class="form-control text-end price-input" name="price[]" 
                                value="<?php echo format_rupiah($detail['price']); ?>" readonly>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Qty</label>
                        <input type="number" class="form-control text-end qty-input" name="qty[]" 
                                value="<?php echo $detail['qty']; ?>" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Subtotal (Rp)</label>
                        <input type="text" class="form-control text-end subtotal-input" 
                                value="<?php echo format_rupiah($detail['subtotal']); ?>" readonly>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-product-btn w-100" data-row-id="<?php echo $current_id; ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <button type="button" id="addProductBtn" class="btn btn-primary mb-4 mt-2">
                <i class="fas fa-plus"></i> Tambah Item Produk
            </button>
            
            <hr>

            <div class="row justify-content-end">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Total Sebelum Pajak (Rp)</label>
                        <input type="text" class="form-control text-end" id="total_sebelum_pajak_display" 
                                value="<?php echo format_rupiah($faktur['subtotal']); ?>" readonly>
                        <input type="hidden" name="total_sebelum_pajak" id="total_sebelum_pajak_hidden" 
                                value="<?php echo htmlspecialchars($faktur['subtotal']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">PPN (11%) (Rp)</label>
                        <input type="text" class="form-control text-end" id="ppn_display" 
                                value="<?php echo format_rupiah($faktur['ppn']); ?>" readonly>
                        <input type="hidden" name="ppn" id="ppn_hidden" 
                                value="<?php echo htmlspecialchars($faktur['ppn']); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="dp" class="form-label">DP/Uang Muka (Rp)</label>
                        <input type="text" class="form-control text-end rupiah-input" id="dp" name="dp" 
                                value="<?php echo format_rupiah($faktur['dp']); ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">GRAND TOTAL (Rp)</label>
                        <input type="text" class="form-control text-end bg-light fw-bold" id="grand_total_display" 
                                value="<?php echo format_rupiah($faktur['grand_total']); ?>" readonly>
                        <input type="hidden" name="grand_total" id="grand_total_hidden" 
                                value="<?php echo htmlspecialchars($faktur['grand_total']); ?>">
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="metode_bayar" class="form-label">Metode Pembayaran</label>
                    <select class="form-select" id="metode_bayar" name="metode_bayar" required>
                        <option value="Transfer" <?php echo ($faktur['metode_bayar'] == 'Transfer') ? 'selected' : ''; ?>>Transfer Bank</option>
                        <option value="Tunai" <?php echo ($faktur['metode_bayar'] == 'Tunai') ? 'selected' : ''; ?>>Tunai</option>
                        <option value="Giro" <?php echo ($faktur['metode_bayar'] == 'Giro') ? 'selected' : ''; ?>>Giro</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <a href="index.php" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-warning"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
            </div>

        </form>
    </div>
</div>

<div id="product-row-template" style="display: none;">
    <div class="row g-3 mb-2 product-row">
        <div class="col-md-5">
            <label class="form-label">Produk</label>
            <select class="form-select product-select" name="id_produk[]" required>
                <option value="">Pilih Produk</option>
                <?php 
                // Reset pointer untuk master produk (Perlu dipanggil lagi karena pointer sudah bergerak)
                mysqli_data_seek($result_produk, 0); 
                while($prod = mysqli_fetch_assoc($result_produk)): 
                    $display_name = htmlspecialchars($prod['nama_produk']) . " (Stok: " . $prod['stock'] . ")";
                ?>
                    <option value="<?php echo $prod['id_produk']; ?>" 
                            data-price="<?php echo $prod['price']; ?>" 
                            data-stock="<?php echo $prod['stock']; ?>">
                        <?php echo $display_name; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Harga Satuan (Rp)</label>
            <input type="text" class="form-control text-end price-input" name="price[]" value="0,00" readonly>
        </div>
        <div class="col-md-2">
            <label class="form-label">Qty</label>
            <input type="number" class="form-control text-end qty-input" name="qty[]" value="1" min="1" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Subtotal (Rp)</label>
            <input type="text" class="form-control text-end subtotal-input" value="0,00" readonly>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="button" class="btn btn-danger remove-product-btn w-100">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productList = document.getElementById('product-list');
    const addProductBtn = document.getElementById('addProductBtn');
    const template = document.getElementById('product-row-template').innerHTML;
    const ppnRate = 0.11; // 11%

    // Helper untuk membersihkan format Rupiah ke Float
    function cleanRupiah(rupiah) {
        if (typeof rupiah === 'string') {
            return parseFloat(rupiah.replace(/\./g, '').replace(',', '.'));
        }
        return parseFloat(rupiah);
    }

    // Helper untuk format Float ke Rupiah
    function formatRupiah(number) {
        // Menggunakan toLocaleString untuk format IDR (pemisah ribuan: '.', pemisah desimal: ',')
        return number.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // Hitung ulang semua total
    function calculateTotals() {
        let subtotal = 0;
        
        // 1. Hitung total semua subtotal
        document.querySelectorAll('.subtotal-input').forEach(input => {
            subtotal += cleanRupiah(input.value);
        });

        // 2. Hitung PPN
        const ppnValue = subtotal * ppnRate;

        // 3. Ambil DP
        const dpValue = cleanRupiah(document.getElementById('dp').value || 0);

        // 4. Hitung Grand Total
        const grandTotal = subtotal + ppnValue - dpValue;

        // 5. Update input tersembunyi dan tampilan
        document.getElementById('total_sebelum_pajak_display').value = formatRupiah(subtotal);
        document.getElementById('total_sebelum_pajak_hidden').value = subtotal.toFixed(2); // Untuk dikirim ke PHP

        document.getElementById('ppn_display').value = formatRupiah(ppnValue);
        document.getElementById('ppn_hidden').value = ppnValue.toFixed(2); // Untuk dikirim ke PHP

        document.getElementById('grand_total_display').value = formatRupiah(grandTotal);
        document.getElementById('grand_total_hidden').value = grandTotal.toFixed(2); // Untuk dikirim ke PHP
    }

    // Handle perubahan Qty dan Produk
    function handleProductChange(event) {
        const row = event.target.closest('.product-row');
        if (!row) return;

        const productSelect = row.querySelector('.product-select');
        const priceInput = row.querySelector('.price-input');
        const qtyInput = row.querySelector('.qty-input');
        const subtotalInput = row.querySelector('.subtotal-input');

        const selectedOption = productSelect.options[productSelect.selectedIndex];
        
        let price = 0;
        let stock = 0;
        
        if (selectedOption.value !== "") {
            // Ambil data harga dan stok dari atribut data
            price = cleanRupiah(selectedOption.getAttribute('data-price') || 0);
            stock = parseInt(selectedOption.getAttribute('data-stock') || 0);
        }

        // Update harga satuan
        priceInput.value = formatRupiah(price);
        
        // Atur Max Qty sesuai stok (opsional, tapi disarankan)
        qtyInput.setAttribute('max', stock);

        // Periksa Qty
        let qty = parseInt(qtyInput.value) || 0;
        if (qty < 1) {
             qty = 1;
             qtyInput.value = 1;
        } else if (qty > stock && stock > 0) {
            // Jika Qty melebihi stok yang tersedia, kembalikan ke batas stok
            qty = stock;
            qtyInput.value = stock;
            alert(`Peringatan: Jumlah pesanan melebihi stok yang tersedia (${stock}). Qty diatur ke ${stock}.`);
        } else if (stock === 0 && qty > 0) {
            qty = 0;
            qtyInput.value = 0;
             alert(`Peringatan: Stok produk ini habis.`);
        }

        // Hitung Subtotal
        const subtotal = price * qty;
        subtotalInput.value = formatRupiah(subtotal);

        calculateTotals();
    }
    
    // Fungsi untuk menambah baris produk
    function addProductRow() {
        const newRow = document.createElement('div');
        newRow.innerHTML = template;
        
        const rowDiv = newRow.querySelector('.product-row');
        rowDiv.id = 'row-' + (productList.childElementCount + 1); 
        
        productList.appendChild(rowDiv);

        // Tambahkan event listener ke elemen-elemen di baris baru
        rowDiv.querySelector('.product-select').addEventListener('change', handleProductChange);
        rowDiv.querySelector('.qty-input').addEventListener('input', handleProductChange);
        rowDiv.querySelector('.remove-product-btn').addEventListener('click', removeProductRow);
        
        // Hitung total setelah menambah baris baru
        calculateTotals();
    }

    // Fungsi untuk menghapus baris produk
    function removeProductRow(event) {
        const row = event.target.closest('.product-row');
        if (productList.childElementCount > 1) {
            row.remove();
            calculateTotals();
        } else {
            alert("Faktur harus memiliki minimal satu item produk.");
        }
    }
    
    // Inisialisasi Event Listeners untuk baris yang sudah ada
    document.querySelectorAll('.product-row').forEach(row => {
        row.querySelector('.product-select').addEventListener('change', handleProductChange);
        row.querySelector('.qty-input').addEventListener('input', handleProductChange);
        row.querySelector('.remove-product-btn').addEventListener('click', removeProductRow);
    });

    // Event Listener untuk tombol tambah produk
    addProductBtn.addEventListener('click', addProductRow);

    // Event Listener untuk DP (Uang Muka)
    document.getElementById('dp').addEventListener('input', function() {
        // Format input DP ke Rupiah saat di-input
        let cleanedValue = cleanRupiah(this.value);
        this.value = formatRupiah(cleanedValue);
        calculateTotals();
    });

    // Memastikan nilai DP yang sudah ada diformat saat load
    const dpInput = document.getElementById('dp');
    dpInput.value = formatRupiah(cleanRupiah(dpInput.value));
    
    // Hitung total saat halaman pertama kali dimuat
    calculateTotals(); 
});
</script>

<?php 
include '../../includes/footer.php';
?>