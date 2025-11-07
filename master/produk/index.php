<?php 
// 1. Sertakan file koneksi dan header
include '../../includes/koneksi.php';
include '../../includes/header.php'; // Menyertakan layout admin (Header, Sidebar)
?>

<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="m-0"><i class="fas fa-box"></i> Data Produk</h5>
    </div>
    <div class="card-body">
        <?php 
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
            $action = isset($_GET['action']) ? $_GET['action'] : 'diproses';
            $msg = '';

            if ($status == 'sukses') {
                $msg = "Data berhasil " . $action . ".";
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $msg . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            } elseif ($status == 'sukses_hapus') {
                $msg = "Data berhasil dihapus.";
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $msg . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            } elseif ($status == 'gagal_hapus') {
                $msg = "Gagal menghapus data. Kemungkinan produk sudah terikat pada faktur transaksi.";
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $msg . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            }
        }
        ?>
        <a href="form.php" class="btn btn-success mb-3">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga (Rp)</th>
                        <th>Jenis</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    // Query untuk mengambil semua data dari tabel produk
                    $query = "SELECT * FROM produk ORDER BY id_produk DESC";
                    $result = mysqli_query($koneksi, $query);

                    // Cek apakah ada data
                    if (mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                            $harga_format = number_format($data['price'], 2, ',', '.'); // Format harga Rupiah
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $data['nama_produk']; ?></td>
                        <td><?php echo $harga_format; ?></td>
                        <td><?php echo $data['jenis']; ?></td>
                        <td><?php echo $data['stock']; ?></td>
                        <td>
                            <a href="form.php?id=<?php echo $data['id_produk']; ?>" class="btn btn-sm btn-warning me-2">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="hapus.php?id=<?php echo $data['id_produk']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Yakin ingin menghapus produk <?php echo $data['nama_produk']; ?>?')">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">Tidak ada data produk.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php 
// 2. Sertakan file footer
include '../../includes/footer.php'; 
?>