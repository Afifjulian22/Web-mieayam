<?php
require_once "session.php";
require_once "../koneksi.php";

// ========== INI HARUS DITEMPATKAN DI AWAL ==========
// Ambil parameter GET dengan aman
$id = $_GET['p'] ?? null;

if (!$id) {
    die("Produk tidak ditemukan.");
}

// Query produk
$queryproduk = mysqli_query($con, "SELECT a.*, b.nama AS nama_kategori FROM produk a JOIN kategori b ON a.kategori_id=b.id WHERE a.id='$id'");

// Cek apakah produk ditemukan
if (mysqli_num_rows($queryproduk) == 0) {
    die("Produk tidak ditemukan.");
}

$data = mysqli_fetch_assoc($queryproduk);
$produk = $data; // INI PENTING: assign ke $produk
// ===================================================

// SEKARANG variabel $produk sudah ada, bisa digunakan
$queryProdukTerkait = mysqli_query(
    $con,
    "SELECT * FROM produk WHERE kategori_id='{$produk['kategori_id']}' AND id!='{$produk['id']}' LIMIT 4"
);

// Query kategori lain
$querykategori = mysqli_query($con, "SELECT * FROM kategori WHERE id!='$produk[kategori_id]'");

//Logika untuk redirect ke login
if (isset($_GET['pesan'])) {
    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php?redirect=produk-detail.php?nama=" . urlencode($produk['nama']));
        exit;
    } else {
        // Jika sudah login, arahkan ke halaman pemesanan
        header("Location: pemesanan.php?produk_id=" . $produk['id'] . "&nama=" . urlencode($produk['nama']));
        exit;
    }
}

// Fungsi generate nama acak
function generateRandomString($length = 10)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }
    return $randomString;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body>
<?php require "navbar.php"; ?>

<div class="container mt-5">
    <h2>Detail Produk</h2>

    <div class="col-12 col-md-6 mb-5">
        <form action="" method="post" enctype="multipart/form-data">
            <div>
                <label for="nama">Nama Produk</label>
                <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" class="form-control" autocomplete="off" required>
            </div>

            <div class="mt-3">
                <label for="kategori">Kategori</label>
                <select name="kategori" id="kategori" class="form-control" required>
                    <option value="<?= $data['kategori_id']; ?>"><?= htmlspecialchars($data['nama_kategori']); ?></option>
                    <?php while ($datakategori = mysqli_fetch_assoc($querykategori)): ?>
                        <option value="<?= $datakategori['id']; ?>"><?= htmlspecialchars($datakategori['nama']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mt-3">
                <label for="harga">Harga</label>
                <input type="number" class="form-control" value="<?= $data['harga']; ?>" name="harga" required>
            </div>

            <div class="mt-3">
                <label for="currentFoto"></label>
                <?php if (!empty($data['foto']) && file_exists("../img/".$data['foto'])): ?>
                    <img src="../img/<?= $data['foto']; ?>" alt="<?= htmlspecialchars($data['nama']); ?>" width="200px">
                <?php else: ?>
                    <p class="text-muted">Tidak ada foto</p>
                <?php endif; ?>
            </div>

            <div class="mt-3">
                <label for="foto">Ganti Foto</label>
                <input type="file" name="foto" class="form-control">
            </div>

            <div class="mt-3">
                <label for="detail">Detail</label>
                <textarea name="detail" id="detail" cols="30" rows="10" class="form-control"><?= htmlspecialchars($data['detail']); ?></textarea>
            </div>

            <div class="mt-3">
                <label for="ketersediaan_stok">Ketersediaan Stok</label>
                <select name="ketersediaan_stok" id="ketersediaan_stok" class="form-control">
                    <option value="<?= $data['ketersediaan_stok']; ?>"><?= htmlspecialchars($data['ketersediaan_stok']); ?></option>
                    <?php if ($data['ketersediaan_stok'] == 'tersedia'): ?>
                        <option value="habis">habis</option>
                    <?php else: ?>
                        <option value="tersedia">tersedia</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary" name="simpan">Simpan</button>
                <button type="submit" class="btn btn-danger" name="delete">Delete</button>
            </div>
        </form>

        <?php
        // Proses simpan
        if (isset($_POST['simpan'])) {
            $nama = htmlspecialchars($_POST['nama']);
            $kategori = htmlspecialchars($_POST['kategori']);
            $harga = htmlspecialchars($_POST['harga']);
            $detail = htmlspecialchars($_POST['detail']);
            $ketersediaan_stok = htmlspecialchars($_POST['ketersediaan_stok']);

            $target_dir = "../img/";
            $nama_file = basename($_FILES["foto"]["name"]);
            $imageFileType = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
            // $size_kb = round($_FILES["foto"]["size"] / 1024, 2); <--- DIHAPUS
            $random_name = generateRandomString(20);
            $new_name = $random_name . "." . $imageFileType;

            if ($nama == '' || $kategori == '' || $harga == '') {
                echo '<div class="alert alert-danger mt-3">Nama, kategori dan harga wajib diisi!</div>';
            } else {
                // Query Update utama
                mysqli_query($con, "UPDATE produk SET kategori_id='$kategori', nama='$nama', harga='$harga', detail='$detail', ketersediaan_stok='$ketersediaan_stok' WHERE id=$id");

                if ($nama_file != '') {
                    // Blok pengecekan ukuran dan tipe file DIHAPUS
                    
                    // LANGSUNG PROSES UPLOAD DAN UPDATE DATABASE
                    move_uploaded_file($_FILES["foto"]["tmp_name"], $target_dir . $new_name);
                    mysqli_query($con, "UPDATE produk SET foto='$new_name' WHERE id=$id");
                    echo '<div class="alert alert-primary mt-3">Produk Berhasil Diupdate</div>';
                    echo '<meta http-equiv="refresh" content="1">';

                    // Blok lama yang dihapus:
                    /*
                    if ($size_kb > 20000) {
                        echo '<div class="alert alert-danger mt-3">File tidak boleh lebih dari 500 Kb</div>';
                    } elseif (!in_array($imageFileType, ['jpg','png','gif'])) {
                        echo '<div class="alert alert-danger mt-3">File wajib bertipe jpg, png, atau gif</div>';
                    } else {
                        // ... upload dan update
                    }
                    */
                } else {
                    // Ini dijalankan jika tidak ada file baru di-upload, tapi data lain di-update
                    echo '<div class="alert alert-primary mt-3">Produk Berhasil Diupdate (Tanpa Ganti Foto)</div>';
                    echo '<meta http-equiv="refresh" content="1">';
                }
            }
        }

        // Proses delete
        if (isset($_POST['delete'])) {
            mysqli_query($con, "DELETE FROM produk WHERE id='$id'");
            echo '<div class="alert alert-danger mt-3">Produk Berhasil Dihapus</div>';
            echo '<meta http-equiv="refresh" content="1; url=produk.php">';
        }
        ?>
    </div>
</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>