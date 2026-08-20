<?php
require_once "session.php";
require_once "../koneksi.php";

// Cek apakah parameter id ada
if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    
    // Hapus data dari database
    $query = mysqli_query($con, "DELETE FROM pemesanan WHERE id='$id'");
    
    if($query) {
        $_SESSION['success'] = "Pesanan #$id berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus pesanan: " . mysqli_error($con);
    }
} else {
    $_SESSION['error'] = "ID pesanan tidak ditemukan!";
}

// Redirect kembali ke halaman pemesanan
header("Location: pemesanan.php");
exit;
?>