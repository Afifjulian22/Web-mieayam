<?php
require_once "session.php";
require_once "../koneksi.php";

// Ambil semua data saran
$querySaran = mysqli_query($con, "SELECT * FROM saran_kritik ORDER BY tanggal DESC");

// Proses hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($con, "DELETE FROM saran_kritik WHERE id = '$id'");
    header("Location: saran.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kritik & Saran</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../fontawesome/css/all.min.css">
</head>

<body>
    <?php require_once "navbar.php"; ?>

    <div class="container mt-4">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="index.php" class="text-decoration-none">Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Kritik & Saran</li>
            </ol>
        </nav>

        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Data Kritik & Saran</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive"> <!-- ini ditambahkan -->
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Nama</th>
                                <th width="20%">Email</th>
                                <th>Pesan</th>
                                <th width="18%">Tanggal</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($querySaran)) : ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama']); ?></td>
                                    <td><?= htmlspecialchars($row['email']); ?></td>
                                    <td><?= nl2br(htmlspecialchars($row['pesan'])); ?></td>
                                    <td><?= $row['tanggal']; ?></td>
                                    <td>
                                        <a
                                            href="saran.php?hapus=<?= $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus?');">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div> <!-- end table-responsive -->

            </div>

        </div>
    </div>

    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../fontawesome/js/all.min.js"></script>
</body>

</html>