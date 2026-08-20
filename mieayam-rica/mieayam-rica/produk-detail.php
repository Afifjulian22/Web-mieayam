<?php
session_start();
require "koneksi.php";

// CEK APAKAH PARAMETER NAMA ADA
if (!isset($_GET['nama']) || $_GET['nama'] == "") {
    header("Location: produk.php");
    exit;
}

$nama = htmlspecialchars($_GET['nama']);

// QUERY PRODUK
$queryProduk = mysqli_query($con, "SELECT * FROM produk WHERE nama='$nama'");
$produk = mysqli_fetch_array($queryProduk);

// CEK JIKA PRODUK TIDAK DITEMUKAN
if (!$produk) {
    header("Location: produk.php?notfound=1");
    exit;
}

// QUERY PRODUK TERKAIT
$queryProdukTerkait = mysqli_query(
    $con,
    "SELECT * FROM produk 
     WHERE kategori_id='{$produk['kategori_id']}' 
     AND id!='{$produk['id']}' 
     LIMIT 4"
);

// ======================= LOGIC LAMA REDIRECT DIHAPUS/DINONAKTIFKAN =======================
// KARENA KITA MENGGUNAKAN MODAL AJAX, LOGIC INI TIDAK DIPERLUKAN LAGI.
/*
if (isset($_GET['pesan'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php?redirect=produk-detail.php?nama=" . urlencode($nama) . "&pesan=true");
        exit;
    } else {
        header("Location: pemesanan.php?nama=" . urlencode($nama));
        exit;
    }
}
*/
// ========================================================================================
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB Kuliner Purbalingga</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=1">
</head>

<body>
    <?php require "navbar.php"; ?>

    <div class="container-fluid py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-5">
                    <img src="img/<?php echo $produk['foto']; ?>" class="w-100" alt="">
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <h1><?php echo $produk['nama']; ?></h1>
                    <p class="fs-5">
                        <?php echo $produk['detail']; ?>
                    </p>
                    <p class="text-harga">
                        Rp<?php echo number_format($produk['harga']); ?>
                    </p>
                    <p class="fs-5">
                        Status Ketersediaan :
                        <strong><?php echo $produk['ketersediaan_stok']; ?></strong>
                    </p>
                    
                    <button
                        class="btn btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#modalPesan"
                        data-produk-id="<?= $produk['id']; ?>" 
                    >
                        <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                    </button>
                    </div>
            </div>
        </div>
    </div>

    <div class="container-fluid py-5 warna2">
        <div class="container">
            <h2 class="text-center text-white mb-5">Produk Terkait</h2>
        </div>
        <div class="row">
            <?php while ($data = mysqli_fetch_array($queryProdukTerkait)) { ?>
                <div class="col-md-6 col-lg-3 mb-3">
                    <a href="produk-detail.php?nama=<?php echo urlencode($data['nama']); ?>">
                        <img src="img/<?php echo $data['foto']; ?>" class="img-fluid img-thumbnail produk-terkait-image" alt="<?php echo $data['nama']; ?>">
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
    
    <div class="modal fade" id="modalPesan" tabindex="-1" aria-labelledby="modalPesanLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPesanLabel">Form Pemesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="modal-body-content">
                    <p class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Memuat form pemesanan...</p>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modalPesan = document.getElementById('modalPesan');
            var modalBody = document.getElementById('modal-body-content');

            modalPesan.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var produkId = button.getAttribute('data-produk-id'); // Ambil ID produk dari tombol
                
                // Tampilkan loading state
                modalBody.innerHTML = '<p class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Memuat form pemesanan...</p>';

                // DISESUAIKAN: Kirim ID produk ke pemesanan.php
                var loadUrl = 'pemesanan.php?id=' + produkId; 
                
                fetch(loadUrl)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Gagal memuat halaman pemesanan.');
                        }
                        return response.text();
                    })
                    .then(html => {
                        // Masukkan konten HTML ke dalam body modal
                        modalBody.innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error loading pemesanan form:', error);
                        modalBody.innerHTML = '<div class="alert alert-danger text-center">Gagal memuat form. Periksa koneksi, path file, atau error server.</div>';
                    });
            });

            // Bersihkan konten saat modal ditutup
            modalPesan.addEventListener('hidden.bs.modal', function(event) {
                // Biarkan loading state agar tampilan tidak kosong saat dibuka lagi
                document.getElementById('modal-body-content').innerHTML = '<p class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Memuat form pemesanan...</p>';
            });
        });
    </script>
    
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>

    <?php require "footer.php"; ?>
</body>
</html>