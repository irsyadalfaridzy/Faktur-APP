<?php 
$page_title = "Form Tambah/Edit Pelanggan"; 
include '../../includes/koneksi.php'; 
include '../../includes/header.php'; 

// --- Logika PHP untuk mode EDIT ---
$is_edit = false;
$id_pelanggan = '';
$perusahaan_cust = '';
$alamat = '';

if (isset($_GET['id'])) {
    $is_edit = true;
    $id_pelanggan = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $query = "SELECT * FROM pelanggan WHERE id_pelanggan = '$id_pelanggan'";
    $result = mysqli_query($koneksi, $query);
    
    if ($data = mysqli_fetch_assoc($result)) {
        $perusahaan_cust = $data['perusahaan_cust'];
        $alamat = $data['alamat'];
    }
}
?>

<div class="card shadow mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="m-0">
            <i class="fas fa-users"></i> <?php echo $is_edit ? 'Edit Data Pelanggan' : 'Tambah Data Pelanggan Baru'; ?>
        </h5>
    </div>
    <div class="card-body">
        
        <form action="proses.php" method="POST">
            
            <?php if ($is_edit): ?>
                <input type="hidden" name="id_pelanggan" value="<?php echo htmlspecialchars($id_pelanggan); ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="perusahaan_cust" class="form-label">Nama Perusahaan (Pelanggan)</label>
                <input type="text" class="form-control" id="perusahaan_cust" name="perusahaan_cust" 
                       value="<?php echo htmlspecialchars($perusahaan_cust); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($alamat); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Data
            </button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php 
include '../../includes/footer.php'; 
?>