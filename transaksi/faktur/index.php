<?php 
$page_title = "Daftar Faktur Penjualan"; 

// HANYA DUA LOMPATAN (../..), BUKAN TIGA (../../../) ATAU EMPAT (../../../../)
include '../../includes/koneksi.php';
include '../../includes/header.php';
?>
<div class="card shadow mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="m-0"><i class="fas fa-list-alt"></i> Daftar Faktur Penjualan</h5>
    </div>
    <div class="card-body">
        
        <?php 
        // Notifikasi dari proses simpan, edit, atau hapus faktur
        if (isset($_GET['alert'])) {
            $alert = htmlspecialchars($_GET['alert']);
            $faktur_no = isset($_GET['faktur']) ? htmlspecialchars($_GET['faktur']) : '';
            $error_msg = isset($_GET['msg']) ? htmlspecialchars(urldecode($_GET['msg'])) : 'Terjadi kesalahan tidak terduga.';

            if ($alert == 'sukses_tambah') {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                      Faktur <strong>'.$faktur_no.'</strong> berhasil disimpan!
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } elseif ($alert == 'success_edit') {
                // ALERT SUKSES EDIT
                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                      <i class="fas fa-edit me-1"></i> Faktur <strong>'.$faktur_no.'</strong> berhasil diubah dan stok telah disesuaikan kembali!
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } elseif ($alert == 'success_delete') {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                      Faktur berhasil dihapus dan stok produk telah dikembalikan!
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            } elseif ($alert == 'error_exception') {
                // ALERT ERROR DARI PROSES EDIT/HAPUS
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                      <i class="fas fa-exclamation-triangle me-1"></i> Gagal! Perubahan dibatalkan. Pesan: '.$error_msg.'
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
        }
        ?>

        <a href="form.php" class="btn btn-success mb-3">
            <i class="fas fa-plus"></i> Buat Faktur Baru
        </a>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Pelanggan (Perusahaan)</th>
                        <th>Grand Total (Rp)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    global $koneksi; 
                    
                    $query = "SELECT 
                                f.no_faktur, 
                                f.tgl_faktur, 
                                f.grand_total, 
                                p.perusahaan_cust 
                              FROM faktur f
                              JOIN pelanggan p ON f.id_pelanggan = p.id_pelanggan
                              ORDER BY f.tgl_faktur DESC";
                    $result = mysqli_query($koneksi, $query);

                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                            $faktur_no = htmlspecialchars($data['no_faktur']);
                            $total_format = number_format($data['grand_total'], 2, ',', '.'); 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $faktur_no; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($data['tgl_faktur'])); ?></td>
                        <td><?php echo htmlspecialchars($data['perusahaan_cust']); ?></td>
                        <td class="text-end fw-bold"><?php echo $total_format; ?></td>
                        <td>
                            <a href="cetak.php?no_faktur=<?php echo urlencode($faktur_no); ?>" 
                                class="btn btn-sm btn-info text-white me-1" target="_blank">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                            
                            <a href="edit.php?no_faktur=<?php echo urlencode($faktur_no); ?>" 
                                class="btn btn-sm btn-warning text-white me-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <button type="button" class="btn btn-sm btn-danger btn-hapus" 
                                    data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" 
                                    data-faktur="<?php echo $faktur_no; ?>">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">Belum ada faktur yang tercatat.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="confirmDeleteModalLabel"><i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus Faktur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus faktur <strong id="faktur-to-delete"></strong>?
        <p class="text-danger mt-2"><i class="fas fa-undo-alt me-1"></i> Tindakan ini akan mengembalikan stok produk yang terpakai ke gudang.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <a id="delete-link" href="#" class="btn btn-danger"><i class="fas fa-trash-alt me-1"></i> Hapus Permanen</a>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Logika untuk Tombol Hapus dan Modal
    const confirmDeleteModal = document.getElementById('confirmDeleteModal');
    
    confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const noFaktur = button.getAttribute('data-faktur');
        
        const fakturToDelete = document.getElementById('faktur-to-delete');
        const deleteLink = document.getElementById('delete-link');
        
        fakturToDelete.textContent = noFaktur;
        deleteLink.href = 'hapus.php?no_faktur=' + encodeURIComponent(noFaktur);
    });
});
</script>

<?php 
include '../../includes/footer.php';
?>-