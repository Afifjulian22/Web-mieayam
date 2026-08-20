<?php
// pemesanan.php (FINAL - FRAGMEN UNTUK MODAL)

session_start();
require "koneksi.php";

// Logika generate random string (Diperlukan untuk nama file foto)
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
// -----------------------------------------------------------------------------------


// PROTEKSI HALAMAN - HARUS LOGIN
if (!isset($_SESSION['user_id'])) {
    // Tampilkan pesan error di Modal jika belum login
    echo '<div class="alert alert-danger text-center">
            <h5><i class="fas fa-exclamation-triangle"></i> Akses Ditolak</h5>
            <p>Anda harus login untuk melakukan pemesanan.</p>
            <button type="button" class="btn btn-secondary" onclick="window.location.href=\'login.php\'">Login Sekarang</button>
          </div>';
    exit;
}

// Mengambil ID Produk
$produk_id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$produk = null;

if ($produk_id > 0) {
    // Gunakan ID untuk mencari produk
    $queryProduk = mysqli_query($con, "SELECT * FROM produk WHERE id='$produk_id'");
    $produk = mysqli_fetch_array($queryProduk);
}

// Proses pemesanan 
$alert = null;
if (isset($_POST['pesan'])) {
    $produk_id_post = intval($_POST['produk_id']);
    
    // Refresh data produk jika perlu (misal: setelah reload POST)
    if (!$produk || $produk['id'] != $produk_id_post) {
        $queryProdukPost = mysqli_query($con, "SELECT * FROM produk WHERE id='$produk_id_post'");
        $produk = mysqli_fetch_array($queryProdukPost);
    }

    if ($produk) {
        $jumlah = $_POST['jumlah'];
        $catatan = $_POST['catatan'];
        $metode = $_POST['metode'];
        $user_id = $_SESSION['user_id'];
        
        $bukti_pembayaran_nama = ''; 
        $lanjut_insert = true; // Flag untuk mengontrol proses insert

        // =========================================================
        // STEP 1: VALIDASI DATA UTAMA DAN VALIDASI BUKTI PEMBAYARAN
        // =========================================================
        if ($produk['ketersediaan_stok'] != 'tersedia') {
            $alert = '<div class="alert alert-danger">Produk tidak tersedia untuk dipesan!</div>';
            $lanjut_insert = false;
        } else if ($jumlah <= 0) {
            $alert = '<div class="alert alert-danger">Jumlah harus lebih dari 0!</div>';
            $lanjut_insert = false;
        } else if ($metode != 'cash' && empty($_FILES['bukti_pembayaran']['name'])) {
            // VALIDASI INI MEMASTIKAN PESAN MUNCUL JIKA TF/QRIS TANPA FOTO
            $alert = '<div class="alert alert-danger">Untuk metode Transfer/QRIS, bukti pembayaran wajib diupload.</div>';
            $lanjut_insert = false;
        } 
        
        // =========================================================
        // STEP 2: PROSES UPLOAD FILE (Hanya jika Lulus Validasi Awal & Metode bukan Cash)
        // =========================================================
        if ($lanjut_insert && $metode != 'cash' && $_FILES['bukti_pembayaran']['name'] != '') {
            
            $target_dir = "img/bukti_transfer/"; 
            $nama_file = basename($_FILES["bukti_pembayaran"]["name"]);
            $imageFileType = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
            $random_name = generateRandomString(20);
            $bukti_pembayaran_nama = $random_name . "." . $imageFileType;

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            if (!move_uploaded_file($_FILES["bukti_pembayaran"]["tmp_name"], $target_dir . $bukti_pembayaran_nama)) {
                $alert = '<div class="alert alert-danger">Gagal upload bukti pembayaran. Silakan coba lagi.</div>';
                $lanjut_insert = false; 
            }
        }
        
        // =========================================================
        // STEP 3: INSERT KE DATABASE (Hanya jika flag 'lanjut_insert' True)
        // =========================================================
        if ($lanjut_insert) {
            $total_harga = $jumlah * $produk['harga'];

            $query = mysqli_query(
                $con,
                "INSERT INTO pemesanan (user_id, produk_id, jumlah, catatan, total_harga, metode_pembayaran, bukti_pembayaran, status) 
                VALUES ('$user_id', '{$produk['id']}', '$jumlah', '$catatan', '$total_harga', '$metode', '$bukti_pembayaran_nama', 'pending')"
            );

            if ($query) {
                // REDIRECT HANYA JIKA SUKSES
                $_SESSION['pemesanan_success'] = "Pesanan Anda untuk **" . $produk['nama'] . "** berhasil dibuat! Total: Rp" . number_format($total_harga, 0, ',', '.');
                header("Location: riwayat-pesanan.php"); 
                exit; 
            } else {
                $alert = '<div class="alert alert-danger">Terjadi kesalahan database: ' . mysqli_error($con) . '</div>';
            }
        }
    } else {
        $alert = '<div class="alert alert-danger">Error: Produk tidak ditemukan saat proses POST.</div>';
    }
}
?>

<div class="pemesanan-modal-content">

    <?php 
    if (isset($alert)) echo $alert; 
    ?>

    <?php if ($produk): ?>

        <h4 class="mb-3 text-dark"><i class="fas fa-utensils text-success me-2"></i> <?php echo $produk['nama']; ?></h4>
        <div class="row mb-3 border-bottom pb-3">
            <div class="col-4">
                <img src="img/<?php echo $produk['foto']; ?>" class="img-fluid rounded" alt="<?php echo $produk['nama']; ?>">
            </div>
            <div class="col-8">
                <p class="mb-1 fw-bold">Harga Satuan:</p>
                <h5 class="text-danger">Rp<?php echo number_format($produk['harga']); ?></h5>
                <p class="mb-1">Status: 
                    <span class="badge bg-<?php echo ($produk['ketersediaan_stok'] == 'tersedia') ? 'success' : 'danger'; ?>">
                        <?php echo ($produk['ketersediaan_stok'] == 'tersedia') ? 'Tersedia' : 'Habis'; ?>
                    </span>
                </p>
            </div>
        </div>

        <?php 
        $bisa_dipesan = ($produk['ketersediaan_stok'] == 'tersedia');
        ?>

        <?php if ($bisa_dipesan): ?>
            <form method="POST" action="pemesanan.php?id=<?= $produk['id']; ?>" enctype="multipart/form-data">
                <input type="hidden" name="produk_id" value="<?= $produk['id']; ?>">
                <input type="hidden" name="id" value="<?= $produk['id']; ?>">
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Pesanan *</label>
                    <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Pedas level sedang, tidak pakai kol"></textarea>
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
                    <label class="form-label fw-semibold">Bukti Pembayaran (Wajib untuk Transfer/QRIS) *</label>
                    <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
                    <small class="text-muted">Upload foto bukti transfer/QRIS.</small>
                </div>

                <div class="d-grid">
                    <button type="submit" name="pesan" class="btn btn-success btn-lg">
                        <i class="fas fa-shopping-cart"></i> Konfirmasi Pesanan
                    </button>
                </div>
            </form>
            
        <?php else: ?>
            <div class="alert alert-danger mt-3 text-center">
                <h5><i class="fas fa-ban"></i> Produk Tidak Dapat Dipesan</h5>
                <p>Saat ini produk <strong><?php echo $produk['nama']; ?></strong> sedang habis atau tidak tersedia.</p>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert alert-warning text-center">
            <h5>Produk Tidak Ditemukan!</h5>
            <p>Parameter produk tidak valid. Silakan pilih produk terlebih dahulu.</p>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
    <?php endif; ?>
    
    <div class="card mt-4">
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
</div>

<script>
    // JAVASCRIPT UNTUK MENYEMBUNYIKAN BUKTI PEMBAYARAN JIKA METODE = CASH
    document.addEventListener('DOMContentLoaded', function() {
        const metodeSelect = document.getElementById('metode_pembayaran');
        const buktiPembayaranDiv = document.getElementById('form_bukti_pembayaran');
        const buktiPembayaranInput = buktiPembayaranDiv.querySelector('input[name="bukti_pembayaran"]');

        function toggleBuktiPembayaran() {
            if (metodeSelect.value === 'cash') {
                buktiPembayaranDiv.style.display = 'none';
                buktiPembayaranInput.removeAttribute('required'); 
            } else {
                buktiPembayaranDiv.style.display = 'block';
            }
        }

        toggleBuktiPembayaran(); 
        metodeSelect.addEventListener('change', toggleBuktiPembayaran);
    });
</script>