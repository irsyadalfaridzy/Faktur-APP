<?php 
// Variabel untuk Breadcrumb (jika sudah diimplementasikan)
$page_title = "Data Master Pelanggan"; 
include '../../includes/koneksi.php';
include '../../includes/header.php'; 
?>

<div class="card shadow mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="m-0"><i class="fas fa-users"></i> Daftar Data Pelanggan</h5>
    </div>
    <div class="card-body">
        <a href="form.php" class="btn btn-success mb-3">
            <i class="fas fa-plus"></i> Tambah Pelanggan
        </a>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Perusahaan (Pelanggan)</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Pastikan query ini sesuai dengan struktur tabel 'pelanggan'
                    $query = "SELECT id_pelanggan, perusahaan_cust, alamat FROM pelanggan ORDER BY id_pelanggan DESC";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    if (mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($data['perusahaan_cust']); ?></td>
                        <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                        <td>
                            <a href="form.php?id=<?php echo $data['id_pelanggan']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                            <a href="hapus.php?id=<?php echo $data['id_pelanggan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="4" class="text-center">Belum ada data pelanggan.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
include '../../includes/footer.php'; 
?>