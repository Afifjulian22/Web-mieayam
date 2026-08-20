<?php
session_start();
require "koneksi.php";

// ambil produk 
$queryProduk = mysqli_query($con, "SELECT id, nama, harga, foto, detail FROM produk LIMIT 6");

// ambil 3 produk terlaris
$queryTerlaris = mysqli_query($con, "
    SELECT p.id, p.nama, p.harga, p.foto, p.detail
    FROM produk_terlaris pt
    JOIN produk p ON pt.id_produk = p.id
    LIMIT 3
");

// ambil 5 kritik & saran terbaru
$querySaran = mysqli_query($con, "SELECT nama, pesan, tanggal FROM saran_kritik ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB Kuliner | Home</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/animation.css">
</head>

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



<body>

    <?php require "navbar.php"; ?>

    <!-- banner -->
    <div class="container-fluid banner d-flex align-items-center">
        <div class="container text-center text-white reveal">
            <h1>Mie Ayam Pakde Joyo</h1>
            <h3>Mau Cari Apa?</h3>
            <div class="col-md-8 offset-md-2">
                <form method="get" action="produk.php">
                    <div class="input-group input-group-lg my-4">
                        <input type="text" class="form-control" placeholder="Nama makanan" name="keyword">
                        <button class="btn warna1 text-white" type="submit">Telusuri</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Top 3 Terlaris -->
    <div class="container-fluid py-5 reveal">
        <div class="container text-center">
            <h3> Produk Terlaris</h3>
            <div class="row mt-4">
                <?php if (mysqli_num_rows($queryTerlaris) > 0): ?>
                    <?php while ($ter = mysqli_fetch_assoc($queryTerlaris)): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 shadow-sm">
                                <div class="image-box">
                                    <a href="produk-detail.php?nama=<?= urlencode($ter['nama']); ?>">
                                        <img src="img/<?= $ter['foto']; ?>" alt="<?= $ter['nama']; ?>">
                                    </a>
                                </div>

                                <div class="card-body text-center">
                                    <h5 class="card-title"><?= htmlspecialchars($ter['nama']); ?></h5>
                                    <p class="card-text">Rp <?= number_format($ter['harga']); ?></p>

                                    <a href="produk-detail.php?nama=<?= urlencode($ter['nama']); ?>" class="btn btn-danger">
                                        Lihat Detail
                                    </a>
                                </div>

                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted text-center">Belum ada produk terlaris.</p>
                <?php endif; ?>
            </div>

            <div class="container text-center">
                <a class="btn btn-outline-danger mt-3 p-3" href="produk.php">Lihat Produk Lainnya</a>
            </div>
        </div>
    </div>

    <!-- tentang kami -->
    <div class="container-fluid warna2 py-5 reveal">
        <div class="container text-center text-white">
            <h3>Tentang Kami</h3>
            <p class="fs-5 mt-3">
                Berdiri sejak 2018,<b> Mie Ayam Rica Bakar Pakde Joyo</b> lahir dari kecintaan mendalam
                Bapak Joyo terhadap cita rasa pedas yang membekas. Bermula dari kedai sederhana dengan
                dua wajan dan tekad baja, kami memulai perjalanan dengan satu misi: menghadirkan pedas
                yang berkarakter, bukan sekadar membuat mata berair. Selama 6 tahun, kami setia menjaga api kompor tetap menyala dari pagi hingga larut malam.
                Bukan sekadar bisnis, tapi ini adalah panggilan jiwa untuk menghidupkan tradisi kuliner Indonesia
                dengan sentuhan modern yang tetap autentik.
            </p>
        </div>
    </div>

    <div class="container mt-5 reveal">
        <h3 class="text-center mb-4">Ulasan Pengunjung</h3>
        <?php if (mysqli_num_rows($querySaran) > 0): ?>
            <?php while ($s = mysqli_fetch_assoc($querySaran)): ?>
                <div class="card my-3 shadow-sm">
                    <div class="card-body text-start">
                        <h5 class="mb-1"><?= htmlspecialchars($s['nama']); ?></h5>
                        <small class="text-muted"><?= date('d M Y', strtotime($s['tanggal'])); ?></small>
                        <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($s['pesan'])); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">Belum ada saran.</p>
        <?php endif; ?>

        <!-- Tombol ke halaman pengisian -->
        <div class="text-center mt-4">
            <a href="tentang-kami.php" class="btn btn-danger btn-lg px-4">Tulis Ulasan anda</a>
        </div><br>


        <!-- Kontak & Map dengan desain baru -->
        <section id="contact" class="contact py-5 bg-light">
            <div class="container reveal">
                <p class="text-center text-muted mb-5">
                    Hubungi kami untuk informasi lebih lanjut atau kunjungi langsung ke lokasi kami.
                </p>

                <div class="row g-4">
                    <!-- Map di kiri -->
                    <div class="col-lg-8">
                        <div class="card shadow border-0 h-100">
                            <div class="card-body p-0 overflow-hidden rounded">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4286.336615423806!2d109.33785327535196!3d-7.396582592613307!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6559adda6cc1a9%3A0x6b9e146c08c70e29!2sMie%20Ayam%20Pak%20De%20JOYO!5e1!3m2!1sid!2sid!4v1765509721912!5m2!1sid!2sid"
                                    width="100%"
                                    height="100%"
                                    style="min-height: 400px; border: 0;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi kontak di kanan -->
                    <div class="col-lg-4">
                        <div class="card shadow border-0 h-100">
                            <div class="card-body p-4">
                                <h4 class="text-primary mb-4"><i class="fas fa-map-marker-alt me-2"></i>Informasi Kontak</h4>

                                <div class="mb-3">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-location-dot text-danger me-2"></i>Alamat</h6>
                                    <p class="text-muted small mb-3">
                                        Jl. Raya Purbalingga - Purwokerto No.KM. 3,<br>
                                        Karangreja, Purbalingga,<br>
                                        Jawa Tengah 53357
                                    </p>
                                </div>

                                <div class="mb-3">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-clock text-success me-2"></i>Jam Operasional</h6>
                                    <p class="text-muted small mb-3">
                                        <strong>Senin - Jumat:</strong> 08.00 - 20.00 WIB<br>
                                        <strong>Sabtu:</strong> 08.00 - 17.00 WIB<br>
                                        <strong>Minggu:</strong> 09.00 - 15.00 WIB
                                    </p>
                                </div>

                                <div class="mb-3">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-phone text-info me-2"></i>Telepon & WhatsApp</h6>
                                    <p class="text-muted small mb-3">
                                        +62 812-3456-7890<br>
                                        +62 823-4567-8901
                                    </p>
                                </div>

                                <div class="mb-4">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-envelope text-warning me-2"></i>Email</h6>
                                    <p class="text-muted small mb-0">
                                        info@webkulinerpurbalingga.com<br>
                                        support@webkulinerpurbalingga.com
                                    </p>
                                </div>

                                <div class="pt-3 border-top">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-headset me-2"></i>Layanan Pelanggan</h6>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge bg-primary p-2 mb-1">Fast Response</span>
                                        <span class="badge bg-success p-2 mb-1">24/7 Support</span>
                                        <span class="badge bg-info p-2 mb-1">Free Consultation</span>
                                        <span class="badge bg-warning p-2 mb-1">Booking Online</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php require "footer.php"; ?>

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