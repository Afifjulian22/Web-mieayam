<?php
session_start();
require "koneksi.php";
function generateRandomString($length = 10)
{
    $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $str = '';
    for ($i = 0; $i < $length; $i++) $str .= $chars[random_int(0, strlen($chars) - 1)];
    return $str;
}

if (!isset($_SESSION['user_id'])) {
    echo '<div class="alert alert-danger text-center">
            <h5><i class="fas fa-exclamation-triangle"></i> Akses Ditolak</h5>
            <p>Anda harus login untuk melakukan pemesanan.</p>
            <button type="button" class="btn btn-secondary" onclick="window.location.href=\'login.php\'">Login Sekarang</button>
          </div>';
    exit;
}

$produk_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$produk = null;
if ($produk_id > 0) {
    $queryProduk = mysqli_query($con, "SELECT * FROM produk WHERE id='$produk_id'");
    $produk = mysqli_fetch_array($queryProduk);
}

$alert = null;

if (isset($_POST['pesan'])) {
    $produk_id_post = intval($_POST['produk_id']);
    $jumlah = intval($_POST['jumlah']);
    $catatan = $_POST['catatan'];
    $metode = $_POST['metode'];
    $user_id = $_SESSION['user_id'];
    $bukti_nama = '';
    $lanjut_insert = true;
    $queryProdukPost = mysqli_query($con, "SELECT * FROM produk WHERE id='$produk_id_post'");
    $produk = mysqli_fetch_array($queryProdukPost);

    if (!$produk) {
        $alert = '<div class="alert alert-danger">Produk tidak ditemukan!</div>';
        $lanjut_insert = false;
    }

    if ($lanjut_insert) {
        $stok = strtolower(trim($produk['ketersediaan_stok']));
        if ($stok !== 'tersedia') {
            $alert = '<div class="alert alert-danger">Produk tidak tersedia untuk dipesan!</div>';
            $lanjut_insert = false;
        } elseif ($jumlah <= 0) {
            $alert = '<div class="alert alert-danger">Jumlah harus lebih dari 0!</div>';
            $lanjut_insert = false;
        } elseif ($metode != 'cash' && empty($_FILES['bukti_pembayaran']['name'])) {
            $alert = '<div class="alert alert-danger">Untuk Transfer, bukti pembayaran wajib diupload.</div>';
            $lanjut_insert = false;
        }
    }

    if ($lanjut_insert && $metode != 'cash' && !empty($_FILES['bukti_pembayaran']['name'])) {
        $dir = "img/bukti_transfer/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['bukti_pembayaran']['name'], PATHINFO_EXTENSION));
        $bukti_nama = generateRandomString(20) . '.' . $ext;
        if (!move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $dir . $bukti_nama)) {
            $alert = '<div class="alert alert-danger">Gagal upload bukti pembayaran.</div>';
            $lanjut_insert = false;
        }
    }

    if ($lanjut_insert) {
        $total = $jumlah * $produk['harga'];
        $query = mysqli_query(
            $con,
            "INSERT INTO pemesanan (user_id, produk_id, jumlah, catatan, total_harga, metode_pembayaran, bukti_pembayaran, status)
             VALUES ('$user_id','{$produk['id']}','$jumlah','$catatan','$total','$metode','$bukti_nama','pending')"
        );
        if ($query) {
            $_SESSION['pemesanan_success'] = "Pesanan untuk **" . $produk['nama'] . "** berhasil! Total: Rp" . number_format($total, 0, ',', '.');
            header("Location: riwayat-pesanan.php");
            exit;
        } else {
            $alert = '<div class="alert alert-danger">Database error: ' . mysqli_error($con) . '</div>';
        }
    }
}
?>

<div class="pemesanan-modal-content">

    <?php if ($alert) echo $alert; ?>

    <?php if ($produk): ?>
        <h4 class="mb-3 text-dark"><i class="fas fa-utensils text-success me-2"></i><?php echo $produk['nama']; ?></h4>
        <form method="POST" action="pemesanan.php?id=<?= $produk['id']; ?>" enctype="multipart/form-data">
            <input type="hidden" name="produk_id" value="<?= $produk['id']; ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Pesanan *</label>
                <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan (Opsional)</label>
                <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Pedas level sedang, tidak pakai kol, dll"></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Metode Pembayaran</label>
                <select class="form-select" name="metode" id="metode_pembayaran" required>
                    <option value="">Pilih Satu</option>
                    <option value="cash">Bayar di Tempat (Cash)</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </div>

            <div class="mb-4" id="form_bukti_pembayaran">
                <label class="form-label fw-semibold">Bukti Pembayaran (Wajib untuk Transfer)</label>
                <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
                <small class="text-muted d-block mt-1">* Wajib diupload jika memilih Transfer/QRIS</small>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" name="pesan" class="btn btn-success btn-lg">
                    <i class="fas fa-shopping-cart"></i> Konfirmasi Pesanan
                </button>
            </div>

            <div class="card mt-3">
                <div class="card-body p-3">
                    <h5 class="mb-2"><i class="fas fa-info-circle text-primary"></i> Informasi Penting:</h5>
                    <ul class="mb-0 small">
                        <li>Pesanan akan diproses dalam 15-30 menit</li>
                        <li>Untuk pembayaran transfer, silakan transfer ke BRI: 1234-5678-9012 (a.n. Pakde Joyo)</li>
                        <li>Konfirmasi pembayaran via WhatsApp: 0812-3456-7890</li>
                        <li>Jam operasional: 08:00 - 21:00 WIB</li>
                    </ul>
                </div>
            </div>

        </form>
    <?php else: ?>
        <div class="alert alert-warning text-center">Produk tidak ditemukan!</div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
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
    });
</script>