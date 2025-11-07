<?php 
// Variabel untuk Breadcrumb (jika sudah diimplementasikan)
$page_title = "Data Master Perusahaan"; 
include '../../includes/koneksi.php';
include '../../includes/header.php'; 
?>

<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="m-0"><i class="fas fa-building"></i> Daftar Data Perusahaan</h5>
    </div>
    <div class="card-body">
        <a href="form.php" class="btn btn-success mb-3">
            <i class="fas fa-plus"></i> Tambah Perusahaan
        </a>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Perusahaan</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Pastikan query ini sesuai dengan struktur tabel 'perusahaan'
                    $query = "SELECT id_perusahaan, nama_perusahaan, alamat, no_telp FROM perusahaan ORDER BY id_perusahaan DESC";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;

                    if (mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($data['nama_perusahaan']); ?></td>
                        <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                        <td><?php echo htmlspecialchars($data['no_telp']); ?></td>
                        <td>
                            <a href="form.php?id=<?php echo $data['id_perusahaan']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                            <a href="hapus.php?id=<?php echo $data['id_perusahaan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center">Belum ada data perusahaan.</td></tr>';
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