<?php
require_once "session.php";
require_once "../koneksi.php";

if(isset($_POST['id']) && isset($_POST['status'])) {
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    
    $query = mysqli_query($con, "UPDATE pemesanan SET status='$status' WHERE id='$id'");
    
    if($query) {
        $_SESSION['success'] = "Status pesanan #$id berhasil diubah ke $status!";
    } else {
        $_SESSION['error'] = "Gagal mengupdate status: " . mysqli_error($con);
    }
}

header("Location: pemesanan.php");
exit;
?>