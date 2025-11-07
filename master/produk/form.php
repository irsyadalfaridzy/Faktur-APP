<?php 
include '../../includes/koneksi.php';
include '../../includes/header.php'; 

// Variabel default untuk mode Tambah
$judul_form = "Tambah Produk Baru";
$mode = "tambah";
$data_produk = [
    'id_produk' => '',
    'nama_produk' => '',
    'price' => '',
    'jenis' => '',
    'stock' => ''
];
$error_message = "";
$success_message = "";

// Cek jika mode EDIT (ada ID di URL)
if (isset($_GET['id'])) {
    $id_edit = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query_edit = "SELECT * FROM produk WHERE id_produk = '$id_edit'";
    $result_edit = mysqli_query($koneksi, $query_edit);
    
    if (mysqli_num_rows($result_edit) == 1) {
        $data_produk = mysqli_fetch_assoc($result_edit);
        $judul_form = "Edit Produk: " . $data_produk['nama_produk'];
        $mode = "edit";
    } else {
        // Jika ID tidak valid, kembalikan ke index
        header("Location: index.php");
        exit();
    }
}

// Proses SUBMIT FORM (CREATE atau UPDATE)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil dan bersihkan data dari form
    $id_produk = mysqli_real_escape_string($koneksi, $_POST['id_produk']);
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $price = mysqli_real_escape_string($koneksi, $_POST['price']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis']);
    $stock = mysqli_real_escape_string($koneksi, $_POST['stock']);
    $mode_submit = mysqli_real_escape_string($koneksi, $_POST['mode_submit']);
    
    if (empty($nama_produk) || empty($price) || empty($stock)) {
        $error_message = "Semua kolom wajib diisi!";
    } else {
        if ($mode_submit == 'tambah') {
            // Logika INSERT (CREATE)
            $query_sql = "INSERT INTO produk (nama_produk, price, jenis, stock) VALUES (
                '$nama_produk', '$price', '$jenis', '$stock'
            )";
            $action = "ditambahkan";
        } else {
            // Logika UPDATE
            $query_sql = "UPDATE produk SET 
                nama_produk = '$nama_produk',
                price = '$price',
                jenis = '$jenis',
                stock = '$stock'
                WHERE id_produk = '$id_produk'";
            $action = "diperbarui";
        }

        if (mysqli_query($koneksi, $query_sql)) {
            $success_message = "Data produk berhasil " . $action . "!";
            // Redirect ke halaman index setelah sukses
            header("Location: index.php?status=sukses&action=" . $action);
            exit();
        } else {
            $error_message = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
}
?>

<div class="card shadow mb-4">
    <div class="card-header bg-secondary text-white">
        <h5 class="m-0"><i class="fas fa-plus-circle"></i> <?php echo $judul_form; ?></h5>
    </div>
    <div class="card-body">
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="form.php">
            <input type="hidden" name="mode_submit" value="<?php echo $mode; ?>">
            <input type="hidden" name="id_produk" value="<?php echo $data_produk['id_produk']; ?>">

            <div class="mb-3">
                <label for="nama_produk" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama_produk" name="nama_produk" 
                       value="<?php echo htmlspecialchars($data_produk['nama_produk']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Harga Jual (Rp)</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" 
                       value="<?php echo htmlspecialchars($data_produk['price']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="jenis" class="form-label">Jenis/Kategori</label>
                <input type="text" class="form-control" id="jenis" name="jenis" 
                       value="<?php echo htmlspecialchars($data_produk['jenis']); ?>">
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stok</label>
                <input type="number" class="form-control" id="stock" name="stock" 
                       value="<?php echo htmlspecialchars($data_produk['stock']); ?>" required>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?php 
include '../../includes/footer.php'; 
?>