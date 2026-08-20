<?php
session_start();
require "koneksi.php";

$queryKategori = mysqli_query($con, "SELECT * FROM kategori");


if (isset($_GET['keyword'])) {
    $keyword = htmlspecialchars($_GET['keyword']);
    $queryProduk = mysqli_query($con, "SELECT * FROM produk WHERE nama LIKE '%$keyword%'");
}

else if (isset($_GET['kategori'])) {
    $kategoriNama = htmlspecialchars($_GET['kategori']);
    $queryGetkategoriId = mysqli_query($con, "SELECT id FROM kategori WHERE nama='$kategoriNama'");
    $kategoriId = mysqli_fetch_array($queryGetkategoriId);

    $queryProduk = mysqli_query($con, "SELECT * FROM produk WHERE kategori_id ='{$kategoriId['id']}'");
}

else {
    $queryProduk = mysqli_query($con, "SELECT * FROM produk");
}

$coutData = mysqli_num_rows($queryProduk);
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
    <link rel="stylesheet" href="css/animation.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>
    <?php require "navbar.php"; ?>

    <!-- banner -->
    <div class="container-fluid banner2 d-flex align-items-center">
        <div class="container">
            <h1 class="text-center text-white reveal">Produk</h1>
        </div>
    </div>

    <!-- body -->
    <div class="container py-5 reveal">
        <div class="row">
            <div class="col-lg-3 mb-5">
                <h3>Kategori</h3>
                <ul class="list-group">
                    <?php while ($kategori = mysqli_fetch_array($queryKategori)) { ?>
                        <a class="no-decoration" href="produk.php?kategori=<?php echo htmlspecialchars($kategori['nama']); ?>">
                            <li class="list-group-item"><?php echo htmlspecialchars($kategori['nama']); ?></li>
                        </a>
                    <?php } ?>
                </ul>
            </div>

            <div class="col-lg-9">
                <?php if ($coutData < 1) { ?>
                    <h3 class="text-center mb-3">Produk yang anda cari tidak tersedia</h3>
                <?php } else { ?>
                    <h3 class="text-center mb-3">Daftar Produk</h3>
                <?php } ?>

                <div class="row">
                    <?php while ($produk = mysqli_fetch_array($queryProduk)) { ?>
                        <div class="col-md-4 mb-4 produk-item">
                            <div class="card h-100">
                                <div class="image-box">
                                    <img src="img/<?php echo htmlspecialchars($produk['foto']); ?>" alt="">
                                </div>
                                <div class="card-body">
                                    <h4 class="card-title"><?php echo htmlspecialchars($produk['nama']); ?></h4>
                                    <p class="card-text text-truncate"><?php echo htmlspecialchars($produk['detail']); ?></p>
                                    <p class="card-text text-harga"><?php echo htmlspecialchars($produk['harga']); ?></p>

                                    <a href="produk-detail.php?nama=<?php echo htmlspecialchars($produk['nama']); ?>"
                                        class="btn btn warna2 text-white">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div>
        </div>
    </div>

    <?php require "footer.php" ?>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const revealElements = document.querySelectorAll(".reveal");

            function revealOnScroll() {
                revealElements.forEach((el) => {
                    const position = el.getBoundingClientRect().top;
                    if (position < window.innerHeight - 100) {
                        el.classList.add("active");
                    }
                });
            }

            window.addEventListener("scroll", revealOnScroll);
            revealOnScroll();
        });
    </script>

</body>

</html>