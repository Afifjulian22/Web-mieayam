<?php
session_start();
require "koneksi.php";

// proses simpan kritik & saran
if (isset($_POST['kirim'])) {
    $nama   = $_POST['nama'];
    $pesan  = $_POST['pesan'];

    // login user
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php?redirect=tentang-kami.php");
        exit;
    } 

    if ($nama == '' || $pesan == '') {
        $alert = '<div class="alert alert-danger">Nama dan Pesan wajib diisi!</div>';
    } else {
        $query = mysqli_query($con, "INSERT INTO saran_kritik (nama, pesan) VALUES ('$nama', '$pesan')");
        if ($query) {
            $alert = '<div class="alert alert-success">Terima kasih! Kritik & saran Anda telah terkirim.</div>';
        } else {
            $alert = '<div class="alert alert-danger">Terjadi kesalahan, coba lagi nanti.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=1">
</head>

<body>
    <?php require "navbar.php"; ?>

    <!-- Header -->
    <div class="container-fluid banner2 d-flex align-items-center">
        <div class="container">
            <h1 class="text-center text-white">Tentang Kami</h1>
        </div>
    </div>

    <!-- Deskripsi -->
    <div class="container-fluid py-5">
        <div class="container fs-5 text-center">

    <div class="story">
        <h3>Mie Ayam Rica Bakar Pakde Joyo</h3>
         <p class="tagline">“Lebih dari Sekadar Mie, Ini adalah Cerita Rasa yang Tak Terlupakan.”</p>
        <p>
                Berdiri sejak 2018,<b> Mie Ayam Rica Bakar Pakde Joyo</b> lahir dari kecintaan mendalam
                Bapak Joyo terhadap cita rasa pedas yang membekas. Bermula dari kedai sederhana dengan
                dua wajan dan tekad baja, kami memulai perjalanan dengan satu misi: menghadirkan pedas
                yang berkarakter, bukan sekadar membuat mata berair. Selama 6 tahun, kami setia menjaga api kompor tetap menyala dari pagi hingga larut malam.
                Bukan sekadar bisnis, tapi ini adalah panggilan jiwa untuk menghidupkan tradisi kuliner Indonesia
                dengan sentuhan modern yang tetap autentik.

            </p>    </div>

          <p><em>- Pakde Joyo & Tim</em></p>
    </div>
        </div>
    </div>



    <!-- FORM KRITIK & SARAN -->
    <!-- <h1><center>Ulasan</center></h1> -->
    <div class="container mt-5 mb-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-danger text-white">
                <center><h4 class="mb-0">Ulasan Anda</h4></center>
            </div>
            <div class="card-body p-4">

                <!-- ALERT -->
                <?php if (isset($alert)) echo $alert; ?>
                
                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama *</label>
                        <input type="text" name="nama" class="form-control" placeholder="Isi nama Anda">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ulasan Anda *</label>
                        <textarea name="pesan" class="form-control" rows="5" placeholder="Tulis ulasan Anda"></textarea>
                    </div>

                    <button type="submit" name="kirim" class="btn btn-danger w-100 py-2">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php require "footer.php"; ?>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
</body>

</html>