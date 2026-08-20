<?php
require_once "session.php";
require_once "../koneksi.php";

// PERBAIKI QUERY: Tambahkan kolom bukti_pembayaran (p.bukti_pembayaran)
$queryPemesanan = mysqli_query($con, "
    SELECT p.*, pr.nama as nama_produk, u.username as nama_user 
    FROM pemesanan p 
    JOIN produk pr ON p.produk_id = pr.id 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.tanggal_pesan DESC
");

// DEBUG: Cek apakah query berhasil
if (!$queryPemesanan) {
    die("Error query: " . mysqli_error($con) . "<br>");
}

// Hitung total pemesanan
$jumlahPemesanan = mysqli_num_rows($queryPemesanan);

// Hitung pemesanan per status
$queryPending = mysqli_query($con, "SELECT COUNT(*) as total FROM pemesanan WHERE status='pending'");
$pending = mysqli_fetch_assoc($queryPending)['total'];

$querySelesai = mysqli_query($con, "SELECT COUNT(*) as total FROM pemesanan WHERE status='selesai'");
$selesai = mysqli_fetch_assoc($querySelesai)['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data Pemesanan</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../fontawesome/css/all.min.css">
</head>

<style>
    .badge-pending {
        background-color: #ffc107;
        color: #000;
    }



    .badge-selesai {
        background-color: #198754;
    }

    .badge-batal {
        background-color: #dc3545;
    }

    .status-select {
        padding: 2px 8px;
        border-radius: 5px;
        border: 1px solid #ddd;
        font-size: 0.9rem;
    }
    
    /* Style untuk Modal Image */
    .modal-img-fit {
        max-width: 100%;
        max-height: 80vh; /* Maksimal 80% dari tinggi viewport */
        width: auto;
        height: auto;
    }
</style>

<body>
    <?php require_once "navbar.php"; ?>

    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">Data Pemesanan</li>
            </ol>
        </nav>

        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total Pemesanan</h6>
                        <h3><?= $jumlahPemesanan ?></h3>
                        <small>Semua pesanan</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <h6>Pending</h6>
                        <h3><?= $pending ?></h3>
                        <small>Menunggu konfirmasi</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Selesai</h6>
                        <h3><?= $selesai ?></h3>
                        <small>Pesanan selesai</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Data Pemesanan</h5>
                <span>Total: <?= $jumlahPemesanan ?> pesanan</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Total Harga</th>
                                <th>Metode Bayar</th>
                                <th>Bukti Bayar</th> 
                                <th>Status</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalPendapatan = 0;
                            while ($data = mysqli_fetch_assoc($queryPemesanan)):
                                $totalPendapatan += $data['total_harga'];
                            ?>
                                <tr>
                                    <td><?= $data['id'] ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($data['tanggal_pesan'])) ?></td>
                                    <td><?= htmlspecialchars($data['nama_user']) ?></td>
                                    <td><?= htmlspecialchars($data['nama_produk']) ?></td>
                                    <td><?= $data['jumlah'] ?></td>
                                    <td>Rp<?= number_format($data['total_harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= ucfirst($data['metode_pembayaran']) ?>
                                        </span>
                                    </td>
                                    
                                    <td>
                                        <?php if (!empty($data['bukti_pembayaran'])): ?>
                                            <button 
                                                class="btn btn-sm btn-warning text-dark" 
                                                data-bs-toggle="modal"
                                                data-bs-target="#buktiModal"
                                                data-img-src="../img/bukti_transfer/<?= $data['bukti_pembayaran'] ?>"
                                                title="Lihat Bukti Pembayaran">
                                                <i class="fas fa-image"></i> Lihat
                                            </button>
                                        <?php else: ?>
                                            <span class="text-muted small">N/A (Cash)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form method="POST" action="update_status.php" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $data['id'] ?>">
                                            <select name="status" class="status-select" onchange="this.form.submit()">
                                                <option value="pending" <?= $data['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                
                                                <option value="selesai" <?= $data['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                                <option value="batal" <?= $data['status'] == 'batal' ? 'selected' : '' ?>>Batal</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <?php if (!empty($data['catatan'])): ?>
                                            <button class="btn btn-sm btn-info" data-bs-toggle="tooltip"
                                                title="<?= htmlspecialchars($data['catatan']) ?>">
                                                <i class="fas fa-sticky-note"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="hapus-pemesanan.php?id=<?= $data['id'] ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus pesanan #<?= $data['id'] ?>?')"
                                            title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <td colspan="5"><strong>Total Pendapatan:</strong></td>
                                <td colspan="7"><strong>Rp<?= number_format($totalPendapatan, 0, ',', '.') ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <?= $_SESSION['success']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <?= $_SESSION['error']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <?php if ($jumlahPemesanan == 0): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                        <h5>Belum ada pemesanan</h5>
                        <p class="text-muted">Data pemesanan akan muncul di sini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="buktiModal" tabindex="-1" aria-labelledby="buktiModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="buktiModalLabel"><i class="fas fa-receipt"></i> Bukti Pembayaran</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <img id="modalImage" src="" class="modal-img-fit" alt="Bukti Pembayaran">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Aktifkan tooltip
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Logika untuk menampilkan gambar di Modal
        var buktiModal = document.getElementById('buktiModal');
        buktiModal.addEventListener('show.bs.modal', function (event) {
            // Button that triggered the modal
            var button = event.relatedTarget; 
            // Extract info from data-bs-* attributes
            var imgSrc = button.getAttribute('data-img-src');
            
            // Update the modal's content.
            var modalImage = buktiModal.querySelector('#modalImage');
            modalImage.src = imgSrc;
        });
    </script>
</body>

</html>