<?php
require_once "session.php";
require_once "../koneksi.php";

// Hitung kategori
$querykategori = mysqli_query($con, "SELECT * FROM kategori");
$jumlahkategori = mysqli_num_rows($querykategori);

// Hitung produk
$queryproduk = mysqli_query($con, "SELECT * FROM produk");
$jumlahproduk = mysqli_num_rows($queryproduk);

// Hitung kritik & saran
$querySaran = mysqli_query($con, "SELECT * FROM saran_kritik");
$jumlahSaran = mysqli_num_rows($querySaran);

// Hitung pemesanan
$queryPemesanan = mysqli_query($con, "SELECT * FROM pemesanan");
$jumlahPemesanan = mysqli_num_rows($queryPemesanan);

// Hitung kategori terlaris (kategori dengan jumlah produk terbanyak)
$queryKategoriTerlaris = mysqli_query($con, "
    SELECT k.nama, COUNT(p.id) AS total 
    FROM kategori k 
    LEFT JOIN produk p ON p.kategori_id = k.id 
    GROUP BY k.id 
    ORDER BY total DESC 
    LIMIT 1
");
$kategoriTerlaris = mysqli_fetch_assoc($queryKategoriTerlaris);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../fontawesome/css/all.min.css">
</head>

<style>
    .summary-box {
        background-color: #0d6efd;
        border-radius: 15px;
        transition: 0.2s;
    }

    .summary-box:hover {
        transform: scale(1.03);
        background-color: #0b5ed7;
    }

    .no-decoration {
        text-decoration: none;
    }
</style>

<body>
    <?php require_once "navbar.php"; ?>

    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">
                    <i class="fa-solid fa-house"></i> Home
                </li>
            </ol>
        </nav>

        <div class="row">

            <!-- Kategori -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="summary-box p-3 text-white">
                    <div class="row">
                        <div class="col-5">
                            <i class="fas fa-list fa-4x text-black-50"></i>
                        </div>
                        <div class="col-7">
                            <h4>Kategori</h4>
                            <p class="fs-5"><?= $jumlahkategori ?> kategori</p>
                            <a href="kategori.php" class="text-white no-decoration">Lihat detail</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Produk -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="summary-box p-3 text-white">
                    <div class="row">
                        <div class="col-5">
                            <i class="fas fa-box fa-4x text-black-50"></i>
                        </div>
                        <div class="col-7">
                            <h4>Produk</h4>
                            <p class="fs-5"><?= $jumlahproduk ?> produk</p>
                            <a href="produk.php" class="text-white no-decoration">Lihat detail</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kritik & Saran -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="summary-box p-3 text-white">
                    <div class="row">
                        <div class="col-5">
                            <i class="fas fa-comment-dots fa-4x text-black-50"></i>
                        </div>
                        <div class="col-7">
                            <h4>Kritik</h4>
                            <p class="fs-5"><?= $jumlahSaran ?> Masukan</p>
                            <a href="saran.php" class="text-white no-decoration">Lihat detail</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kategori Terlaris -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="summary-box p-3 text-white">
                    <div class="row">
                        <div class="col-5">
                            <i class="fas fa-fire fa-4x text-black-50"></i>
                        </div>
                        <div class="col-7">
                            <h4>Terlaris</h4>

                            <p class="fs-6">
                                <?= $kategoriTerlaris['nama']; ?><br>
                                <small><?= $kategoriTerlaris['total']; ?> produk</small>
                            </p>

                            <a href="produk-terlaris.php" class="text-white no-decoration">Lihat kategori</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pemesanan -->
            <div class="col-lg-3 col-md-6 col-12 mb-3">
                <div class="summary-box p-3 text-white">
                    <div class="row">
                        <div class="col-5">
                            <i class="fas fa-shopping-cart fa-4x text-black-50"></i>
                        </div>
                        <div class="col-7">
                            <h4>Pemesanan</h4>
                            <p class="fs-5"><?= $jumlahPemesanan ?> pesanan</p>
                            <a href="pemesanan.php" class="text-white no-decoration">Lihat detail</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../fontawesome/js/all.min.js"></script>
</body>

</html>