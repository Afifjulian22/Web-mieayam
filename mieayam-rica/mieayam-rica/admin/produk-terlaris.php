<?php
session_start();
require "../koneksi.php"; // koneksi database

// Ambil semua produk
$queryProduk = mysqli_query($con, "SELECT id, nama, foto, harga FROM produk");

// Ambil produk terlaris saat ini
$terlarisNow = [];
$resultTerlaris = mysqli_query($con, "SELECT id_produk FROM produk_terlaris");
while ($row = mysqli_fetch_assoc($resultTerlaris)) {
    $terlarisNow[] = $row['id_produk'];
}

// fitur hapus
if (isset($_GET['hapus'])) {
    $idHapus = intval($_GET['hapus']);

    mysqli_query($con, "DELETE FROM produk_terlaris WHERE id_produk='$idHapus'");

    $success = "Produk terlaris berhasil dihapus.";

    // Update daftar terlaris setelah dihapus
    $terlarisNow = [];
    $resultTerlaris = mysqli_query($con, "SELECT id_produk FROM produk_terlaris");
    while ($row = mysqli_fetch_assoc($resultTerlaris)) {
        $terlarisNow[] = $row['id_produk'];
    }
}

// proses simpan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selected = $_POST['terlaris'] ?? [];

    if (count($selected) > 3) {
        $error = "Maksimal 3 produk bisa dijadikan terlaris.";
    } else {

        // Hapus semua record lama
        mysqli_query($con, "DELETE FROM produk_terlaris");

        // Insert produk terlaris baru
        foreach ($selected as $id_produk) {
            mysqli_query($con, "INSERT INTO produk_terlaris (id_produk) VALUES ('$id_produk')");
        }

        $success = "Daftar produk terlaris berhasil diperbarui!";


        $terlarisNow = $selected;
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin | Top 3 Produk Terlaris</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <style>
        .image-box {
            height: 250px;
            overflow: hidden;
        }

        .image-box img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            object-position: center;
        }
    </style>


</head>


<body>
    <?php require "navbar.php"; ?>
    <div class="container py-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="index.php" class="text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Terlaris</li>
            </ol>
        </nav>
        <h2 class="mb-4">Atur Top 3 Produk Terlaris</h2>
        <form method="POST">
            <div class="row">
                <?php while ($p = mysqli_fetch_assoc($queryProduk)): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="image-box">
                                <img src="../img/<?= $p['foto']; ?>" class="w-100">
                            </div>
                            <div class="card-body text-center">
                                <h5 class="card-title"><?= htmlspecialchars($p['nama']); ?></h5>
                                <p class="card-text">Rp <?= number_format($p['harga']); ?></p>
                                <!-- hapus kategori -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="terlaris[]" value="<?= $p['id']; ?>"
                                        <?= in_array($p['id'], $terlarisNow) ? "checked" : ""; ?>>
                                    <label class="form-check-label">Jadikan Terlaris</label>
                                </div>

                                <?php if (in_array($p['id'], $terlarisNow)): ?>
                                    <a href="produk-terlaris.php?hapus=<?= $p['id']; ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Hapus produk ini dari daftar terlaris?')">
                                        Hapus dari Terlaris
                                    </a>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

            <button type="submit" class="btn btn-primary mt-3">Simpan Top 3 Terlaris</button>
        </form>
    </div>

    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>