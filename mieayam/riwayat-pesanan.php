<?php
session_start();
require "koneksi.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$queryPesananUser = mysqli_query(
    $con,
    "SELECT p.*, pr.nama as nama_produk, pr.foto as foto_produk
     FROM pemesanan p
     JOIN produk pr ON p.produk_id = pr.id
     WHERE p.user_id = '$user_id'
     ORDER BY p.tanggal_pesan DESC"
);

$jumlahPesanan = mysqli_num_rows($queryPesananUser);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan Saya - WEB Kuliner Purbalingga</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">


    <style>
        .card-pesanan {
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .produk-img-riwayat {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require "navbar.php"; ?>

    <!-- KONTEN UTAMA -->
    <main class="flex-fill">
        <div class="container py-5">

            <h2 class="mb-4">
                <i class="fas fa-history text-primary"></i> Riwayat Pesanan Saya
            </h2>

            <?php if (isset($_SESSION['pemesanan_success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <h4 class="alert-heading">Pesanan Berhasil!</h4>
                    <p><?= $_SESSION['pemesanan_success']; ?></p>
                    <hr>
                    <p class="mb-0 small">
                        Pesanan Anda akan segera diproses. Silakan tunggu konfirmasi status dari Admin.
                    </p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['pemesanan_success']); ?>
            <?php endif; ?>

            <?php if ($jumlahPesanan == 0): ?>
                <div class="alert alert-info text-center py-5 mt-5">
                    <i class="fas fa-box-open fa-3x mb-3"></i>
                    <h4 class="mb-2">Anda belum memiliki riwayat pemesanan.</h4>
                    <p>Ayo jelajahi produk kami dan buat pesanan pertama Anda!</p>
                    <a href="produk.php" class="btn btn-primary">
                        <i class="fas fa-utensils"></i> Lihat Produk
                    </a>
                </div>
            <?php else: ?>

                <p class="mb-4">Total <?= $jumlahPesanan ?> pesanan ditemukan.</p>

                <?php while ($pesanan = mysqli_fetch_assoc($queryPesananUser)): ?>
                    <div class="card-pesanan p-3">
                        <div class="row align-items-center">

                            <div class="col-md-7 col-9">
                                <div class="d-flex align-items-center">
                                    <img src="img/<?= $pesanan['foto_produk']; ?>"
                                        class="produk-img-riwayat me-3"
                                        alt="<?= $pesanan['nama_produk']; ?>">

                                    <div>
                                        <h5 class="mb-1"><?= htmlspecialchars($pesanan['nama_produk']); ?></h5>
                                        <p class="mb-1 small text-muted">
                                            Tanggal: <?= date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])); ?>
                                        </p>

                                        <span class="badge 
                                            <?php
                                            if ($pesanan['status'] == 'pending') echo 'bg-warning text-dark';
                                            elseif ($pesanan['status'] == 'selesai') echo 'bg-success';
                                            elseif ($pesanan['status'] == 'batal') echo 'bg-danger';
                                            else echo 'bg-secondary';
                                            ?>">
                                            <?= ucfirst($pesanan['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5 col-3 text-end">
                                <p class="mb-0 fw-bold">jumlah: <?= $pesanan['jumlah']; ?></p>
                                <h5 class="text-danger mb-0">
                                    Rp<?= number_format($pesanan['total_harga'], 0, ',', '.'); ?>
                                </h5>

                                <?php if (!empty($pesanan['catatan'])): ?>
                                    <button class="btn btn-sm btn-outline-info mt-2"
                                        data-bs-toggle="tooltip"
                                        title="<?= htmlspecialchars($pesanan['catatan']); ?>">
                                        <i class="fas fa-sticky-note"></i> Catatan
                                    </button>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                <?php endwhile; ?>

            <?php endif; ?>

        </div>
    </main>

    <!-- FOOTER -->
    <?php require "footer.php"; ?>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        var tooltipTriggerList = [].slice.call(
            document.querySelectorAll('[data-bs-toggle="tooltip"]')
        );
        tooltipTriggerList.map(function(el) {
            return new bootstrap.Tooltip(el);
        });
    </script>

</body>

</html>