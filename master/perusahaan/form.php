<?php 
$page_title = "Form Tambah/Edit Perusahaan"; 
include '../../includes/koneksi.php'; 
include '../../includes/header.php'; 

// --- Logika PHP untuk mode EDIT ---
$is_edit = false;
$id_perusahaan = '';
$nama_perusahaan = '';
$alamat = '';
$no_telp = '';

if (isset($_GET['id'])) {
    $is_edit = true;
    $id_perusahaan = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $query = "SELECT * FROM perusahaan WHERE id_perusahaan = '$id_perusahaan'";
    $result = mysqli_query($koneksi, $query);
    
    if ($data = mysqli_fetch_assoc($result)) {
        $nama_perusahaan = $data['nama_perusahaan'];
        $alamat = $data['alamat'];
        $no_telp = $data['no_telp'];
    }
}
?>

<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="m-0">
            <i class="fas fa-building"></i> <?php echo $is_edit ? 'Edit Data Perusahaan' : 'Tambah Data Perusahaan Baru'; ?>
        </h5>
    </div>
    <div class="card-body">
        
        <form action="proses.php" method="POST">
            
            <?php if ($is_edit): ?>
                <input type="hidden" name="id_perusahaan" value="<?php echo htmlspecialchars($id_perusahaan); ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" 
                       value="<?php echo htmlspecialchars($nama_perusahaan); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($alamat); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="no_telp" class="form-label">No. Telepon</label>
                <input type="text" class="form-control" id="no_telp" name="no_telp" 
                       value="<?php echo htmlspecialchars($no_telp); ?>" required>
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