<?php 
$page_title = "Buat Faktur Penjualan Baru"; 
include '../../includes/koneksi.php';
include '../../includes/header.php';

// Ambil Data Master untuk dropdown
// Pastikan koneksi.php sudah tersedia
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

// Generate Nomor Faktur Otomatis
// Cari nomor faktur terakhir
$query_last_faktur = "SELECT no_faktur FROM faktur ORDER BY no_faktur DESC LIMIT 1";
$result_last_faktur = mysqli_query($koneksi, $query_last_faktur);
$last_faktur = mysqli_fetch_assoc($result_last_faktur);

$new_no_faktur = "F-" . date('Ymd') . "-001"; // Default

if ($last_faktur) {
    $last_num = substr($last_faktur['no_faktur'], -3); // Ambil 3 digit terakhir (misalnya 001)
    $current_date_prefix = "F-" . date('Ymd') . "-";
    
    // Cek apakah tanggal faktur terakhir sama dengan hari ini
    if (substr($last_faktur['no_faktur'], 0, 9) == substr($current_date_prefix, 0, 9)) {
        $next_num = intval($last_num) + 1;
        $new_no_faktur = $current_date_prefix . str_pad($next_num, 3, '0', STR_PAD_LEFT);
    } 
    // Jika tanggal berbeda, kembali ke -001 untuk hari ini
}

?>

<div class="card shadow mb-4">
    <div class="card-header bg-danger text-white">
        <h5 class="m-0"><i class="fas fa-plus"></i> Buat Faktur Penjualan Baru</h5>
    </div>
    <div class="card-body">

        <?php 
        // Notifikasi error dari proses.php (jika gagal disimpan)
        if (isset($_GET['alert']) && $_GET['alert'] == 'error_exception') {
            $error_msg = isset($_GET['msg']) ? htmlspecialchars(urldecode($_GET['msg'])) : 'Gagal menyimpan. Terjadi kesalahan saat memproses data.';
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <i class="fas fa-exclamation-triangle me-1"></i> Gagal! Pesan: '.$error_msg.'
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>';
        }
        ?>

        <!-- Arahkan ke proses.php untuk menyimpan data baru -->
        <form id="fakturForm" action="proses.php" method="POST">
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <label for="no_faktur" class="form-label">No. Faktur</label>
                    <input type="text" class="form-control" id="no_faktur" name="no_faktur" 
                           value="<?php echo htmlspecialchars($new_no_faktur); ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="tgl_faktur" class="form-label">Tanggal Faktur</label>
                    <input type="date" class="form-control" id="tgl_faktur" name="tgl_faktur" 
                           value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="due_date" class="form-label">Jatuh Tempo</label>
                    <!-- Default 30 hari dari tanggal faktur -->
                    <input type="date" class="form-control" id="due_date" name="due_date" 
                           value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="id_perusahaan" class="form-label">Perusahaan Penerbit</label>
                    <select class="form-select" id="id_perusahaan" name="id_perusahaan" required>
                        <option value="">Pilih Perusahaan</option>
                        <?php while($p = mysqli_fetch_assoc($result_perusahaan)): ?>
                            <option value="<?php echo $p['id_perusahaan']; ?>">
                                <?php echo htmlspecialchars($p['nama_perusahaan']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="id_pelanggan" class="form-label">Pelanggan (Perusahaan)</label>
                    <select class="form-select" id="id_pelanggan" name="id_pelanggan" required>
                        <option value="">Pilih Pelanggan</option>
                        <?php while($c = mysqli_fetch_assoc($result_pelanggan)): ?>
                            <option value="<?php echo $c['id_pelanggan']; ?>">
                                <?php echo htmlspecialchars($c['perusahaan_cust']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <hr>
            <h6 class="mb-3"><i class="fas fa-box-open"></i> Detail Produk</h6>
            
            <div id="product-list">
                <!-- Baris produk akan ditambahkan oleh JavaScript secara default -->
            </div>
            
            <button type="button" id="addProductBtn" class="btn btn-primary mb-4 mt-2">
                <i class="fas fa-plus"></i> Tambah Item Produk
            </button>
            
            <hr>

            <!-- Bagian Total -->
            <div class="row justify-content-end">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Total Sebelum Pajak (Rp)</label>
                        <input type="text" class="form-control text-end" id="total_sebelum_pajak_display" value="0,00" readonly>
                        <input type="hidden" name="total_sebelum_pajak" id="total_sebelum_pajak_hidden" value="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">PPN (11%) (Rp)</label>
                        <input type="text" class="form-control text-end" id="ppn_display" value="0,00" readonly>
                        <input type="hidden" name="ppn" id="ppn_hidden" value="0.00">
                    </div>
                    <div class="mb-3">
                        <label for="dp" class="form-label">DP/Uang Muka (Rp)</label>
                        <input type="text" class="form-control text-end rupiah-input" id="dp" name="dp" value="0,00">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">GRAND TOTAL (Rp)</label>
                        <input type="text" class="form-control text-end bg-light fw-bold" id="grand_total_display" value="0,00" readonly>
                        <input type="hidden" name="grand_total" id="grand_total_hidden" value="0.00">
                    </div>
                </div>
            </div>

            <!-- Metode Pembayaran -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="metode_bayar" class="form-label">Metode Pembayaran</label>
                    <select class="form-select" id="metode_bayar" name="metode_bayar" required>
                        <option value="Transfer">Transfer Bank</option>
                        <option value="Tunai">Tunai</option>
                        <option value="Giro">Giro</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <a href="index.php" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i> Simpan Faktur</button>
            </div>

        </form>
    </div>
</div>

<!-- Template untuk menambah baris produk baru -->
<div id="product-row-template" style="display: none;">
    <div class="row g-3 mb-2 product-row">
        <div class="col-md-5">
            <label class="form-label">Produk</label>
            <select class="form-select product-select" name="id_produk[]" required>
                <option value="">Pilih Produk</option>
                <?php 
                // Reset pointer untuk master produk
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
        document.getElementById('total_sebelum_pajak_hidden').value = subtotal.toFixed(2);

        document.getElementById('ppn_display').value = formatRupiah(ppnValue);
        document.getElementById('ppn_hidden').value = ppnValue.toFixed(2);

        document.getElementById('grand_total_display').value = formatRupiah(grandTotal);
        document.getElementById('grand_total_hidden').value = grandTotal.toFixed(2);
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
            price = cleanRupiah(selectedOption.getAttribute('data-price') || 0);
            stock = parseInt(selectedOption.getAttribute('data-stock') || 0);
        }

        // Update harga satuan
        priceInput.value = formatRupiah(price);
        
        // Atur Max Qty sesuai stok
        qtyInput.setAttribute('max', stock);

        // Periksa Qty
        let qty = parseInt(qtyInput.value) || 0;
        if (qty < 1) {
             qty = 1;
             qtyInput.value = 1;
        } else if (qty > stock && stock > 0) {
            qty = stock;
            qtyInput.value = stock;
            // Gunakan console.error atau custom modal, JANGAN gunakan alert()
            console.error(`Peringatan: Jumlah pesanan melebihi stok yang tersedia (${stock}). Qty diatur ke ${stock}.`);
        } else if (stock === 0 && qty > 0) {
            qty = 0;
            qtyInput.value = 0;
            console.error(`Peringatan: Stok produk ini habis.`);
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
        productList.appendChild(rowDiv);

        // Tambahkan event listener ke elemen-elemen di baris baru
        rowDiv.querySelector('.product-select').addEventListener('change', handleProductChange);
        rowDiv.querySelector('.qty-input').addEventListener('input', handleProductChange);
        rowDiv.querySelector('.remove-product-btn').addEventListener('click', removeProductRow);
        
        // Pilih produk pertama di baris baru agar kalkulasi langsung berjalan
        // handleProductChange({ target: rowDiv.querySelector('.product-select') }); 
        
        // Hitung total setelah menambah baris baru
        calculateTotals();
    }

    // Fungsi untuk menghapus baris produk
    function removeProductRow(event) {
        const row = event.target.closest('.product-row');
        // Jika hanya ada 1 baris, cegah penghapusan
        if (productList.childElementCount > 1) {
            row.remove();
            calculateTotals();
        } else {
             console.error("Faktur harus memiliki minimal satu item produk.");
        }
    }

    // Event Listener untuk tombol tambah produk
    addProductBtn.addEventListener('click', addProductRow);

    // Event Listener untuk DP (Uang Muka)
    document.getElementById('dp').addEventListener('input', function() {
        // Format input DP ke Rupiah saat di-input
        let cleanedValue = cleanRupiah(this.value);
        this.value = formatRupiah(cleanedValue);
        calculateTotals();
    });
    
    // Tambahkan baris produk pertama saat load
    addProductRow();
    
    // Hitung total saat halaman pertama kali dimuat
    calculateTotals(); 
});
</script>

<?php 
include '../../includes/footer.php';
?>.