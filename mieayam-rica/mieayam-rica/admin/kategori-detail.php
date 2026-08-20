<?php // 4 41:18
require_once "session.php";
require_once "..//koneksi.php";

$id = $_GET['p'];

$query = mysqli_query($con, "SELECT *FROM kategori WHERE id= '$id'");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>

<body>
    <?php require "navbar.php"; ?>
    <div class="container mt-5">
        <h2>Detail Kategori</h2>

        <div class="col-12 col-md-6">
            <form action="" method="post">
                <div>
                    <label for="kategori">kategori</label>
                    <input type="text" name="kategori" id="kategori" class="form-control" value="<?php echo $data['nama']; ?>">
                </div>

                <div class="mt-5">
                    <button type="submit" class="btn btn-primary" name="editbtn">Edit</button>
                    <button type="submit" class="btn btn-danger" name="deletebtn">Delete</button>
                </div>
            </form>
            <?php
            if (isset($_POST['editbtn'])) {
                $kategori = htmlspecialchars($_POST['kategori']);
                if ($data['nama'] == $kategori) {
            ?>
                    <meta http-equiv="refresh" content="0; url=kategori.php" />
                    <?php
                } else {
                    $query = mysqli_query($con, "SELECT * FROM kategori WHERE nama= '$kategori'");
                    $jumlahdata = mysqli_num_rows($query);

                    if ($jumlahdata > 0) {
                    ?>
                        <div class="alert alert-warning mt-3" role="alert">
                            Kategori sudah ada!
                        </div>
                        <?php
                    } else {
                        $querySimpan = mysqli_query($con, "UPDATE kategori SET nama= '$kategori' WHERE id='$id'");
                        if ($querySimpan) {
                        ?>
                            <div class="alert alert-primary mt-3" role="alert">
                                Kategori Berhasil Diupdate
                            </div>
                            <meta http-equiv="refresh" content="1; url=kategori.php" />
                    <?php
                        } else {
                            echo mysqli_error($con);
                        }
                    }
                }
            }
            if (isset($_POST['deletebtn'])) {
                $querycek = mysqli_query($con, "SELECT * FROM produk WHERE kategori_id ='$id'");
                $dataCount = mysqli_num_rows($querycek);
                if ($dataCount > 0) {
                    ?>
                    <div class="alert alert-danger mt-3" role="alert">
                        Kategori tidak bisa dihapus karena sudah digunakan di Produk
                    </div>
                <?php
                die();
                }
                $querydelete = mysqli_query($con, "DELETE FROM kategori WHERE id='$id'");

                if ($querydelete) {
                ?>
                    <div class="alert alert-primary mt-3" role="alert">
                        Kategori Berhasil Terhapus
                    </div>
                    <meta http-equiv="refresh" content="1; url=kategori.php" />
            <?php
                } else {
                    echo mysqli_error($con);
                }
            }
            ?>
        </div>
    </div>

    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>