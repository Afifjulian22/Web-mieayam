<?php
session_start();
require "koneksi.php";

if (!isset($_GET['nama']) || $_GET['nama'] == "") {
    header("Location: produk.php");
    exit;
}

$nama = htmlspecialchars($_GET['nama']);
$queryProduk = mysqli_query($con, "SELECT * FROM produk WHERE nama='$nama'");
$produk = mysqli_fetch_array($queryProduk);

if (!$produk) {
    header("Location: produk.php?notfound=1");
    exit;
}

$queryProdukTerkait = mysqli_query(
    $con,
    "SELECT * FROM produk 
     WHERE kategori_id='{$produk['kategori_id']}' 
     AND id!='{$produk['id']}' 
     LIMIT 4"
);

$produkTerkaitArray = [];
while ($row = mysqli_fetch_array($queryProdukTerkait)) {
    $produkTerkaitArray[] = $row;
}
$jumlahTerkait = count($produkTerkaitArray);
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
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php require "navbar.php"; ?>

<!-- DETAIL PRODUK -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5">
                <div class="foto-produk-wrapper">
                    <img src="img/<?php echo $produk['foto']; ?>" alt="<?php echo $produk['nama']; ?>">
                </div>
            </div>
            <div class="col-lg-6 offset-lg-1">
                <h1><?php echo $produk['nama']; ?></h1>
                <p class="fs-5"><?php echo nl2br(strip_tags($produk['detail'])); ?></p>
                <p class="text-harga">Rp<?php echo number_format($produk['harga']); ?></p>
                <p class="fs-5">Status Ketersediaan: <strong><?php echo $produk['ketersediaan_stok']; ?></strong></p>

                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPesan" data-produk-id="<?= $produk['id']; ?>">
                    <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- PRODUK TERKAIT -->
<?php if($jumlahTerkait > 0): ?>
<div class="container-fluid py-5 warna2">
    <div class="container">
        <h2 class="text-center text-white mb-5">Produk Terkait</h2>
        <div class="row <?php echo ($jumlahTerkait < 4) ? 'justify-content-center' : ''; ?>">
            <?php foreach ($produkTerkaitArray as $data): ?>
                <div class="col-6 col-md-4 col-lg-3 mb-3 text-center">
                    <a href="produk-detail.php?nama=<?php echo urlencode($data['nama']); ?>">
                        <img src="img/<?php echo $data['foto']; ?>" class="img-fluid img-thumbnail produk-terkait-image" alt="<?php echo $data['nama']; ?>">
                        <p class="mt-2 fw-semibold text-white"><?php echo $data['nama']; ?></p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- MODAL PEMESANAN -->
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
        var produkId = button.getAttribute('data-produk-id');

        modalBody.innerHTML = '<p class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Memuat form pemesanan...</p>';

        fetch('pemesanan.php?id=' + produkId)
            .then(response => response.text())
            .then(html => {
                modalBody.innerHTML = html;

                const metodeSelect = document.getElementById('metode_pembayaran');
                const buktiDiv = document.getElementById('form_bukti_pembayaran');
                const buktiInput = buktiDiv.querySelector('input[name="bukti_pembayaran"]');

                function toggleBukti() {
                    if (metodeSelect.value === 'cash') {
                        buktiDiv.style.display = 'none';
                        buktiInput.removeAttribute('required');
                    } else {
                        buktiDiv.style.display = 'block';
                        buktiInput.setAttribute('required', 'required');
                    }
                }
                toggleBukti();
                metodeSelect.addEventListener('change', toggleBukti);
            })
            .catch(error => {
                modalBody.innerHTML = '<div class="alert alert-danger text-center">Gagal memuat form. Periksa koneksi.</div>';
            });
    });

    modalPesan.addEventListener('hidden.bs.modal', function() {
        modalBody.innerHTML = '<p class="text-center text-muted"><i class="fas fa-spinner fa-spin"></i> Memuat form pemesanan...</p>';
    });
});
</script>

<script src="bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="fontawesome/js/all.min.js"></script>
<?php require "footer.php"; ?>
</body>
</html>
