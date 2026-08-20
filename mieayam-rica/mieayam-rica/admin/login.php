<?php
session_start();
// Path koneksi disesuaikan, karena berada di dalam folder admin
require "../koneksi.php";

// LOGIKA PHP LOGIN ADMIN ANDA (TIDAK DIUBAH)
$error_message = null;
if (isset($_POST['loginbtn'])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Asumsi: Admin adalah user yang terdaftar di tabel 'users'
    $query = mysqli_query($con,  "SELECT * FROM users WHERE username='$username'");
    $countdata = mysqli_num_rows($query);
    $data = mysqli_fetch_array($query);

    if ($countdata > 0) {
        // Cek password dan pastikan ini adalah akun Admin (Asumsi: semua user di tabel 'users' adalah admin, atau tambahkan kolom 'role' jika perlu)
        // **CATATAN PENTING: Jika Anda memiliki kolom role/level, tambahkan pengecekan di sini:**
        /*
        if (password_verify($password, $data['password']) && $data['role'] == 'admin') {
            // ... logic sukses
        }
        */

        // Menggunakan logika Anda yang sudah ada:
        if (password_verify($password, $data['password'])) {
            $_SESSION['username'] = $data['username'];
            $_SESSION['login'] = true;
            header('location: ../admin'); // Pastikan path redirect sudah benar
            exit;
        } else {
            $error_message = "Password salah!";
        }
    } else {
        $error_message = "Akun tidak tersedia!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">

    <style>
        body {
            /* Meniru tampilan pop-up di tengah layar */
            background-image: url('../img/background-stadium.jpg');
            /* Ubah path background jika berbeda */
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .login-card {
            background-color: #ffffff;
            /* Warna putih */
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            max-width: 350px;
            width: 100%;
        }

        .login-title {
            color: #ba0a0a;
            /* Warna hijau */
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn-login {
            background-color: #ba0a0a;
            color: #fff;
            border: none;
            padding: 10px 0;
            border-radius: 10px;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: #f38b8b;
        }

        .form-control {
            border: none;
            border-bottom: 1px solid #ddd;
            border-radius: 0;
            padding: 5px 0;
            margin-bottom: 20px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #ba0a0a;
        }

        /* Hapus style lama: .main, .login-box */
    </style>
</head>

<body>
    <div class="login-card">
        <div class="text-center">
            <h4 class="login-title">Admin Login</h4>
        </div>

        <form action="" method="post">

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" name="username" id="username" autocomplete="off" required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password" required>
            </div>

            <div>
                <button class="btn btn-login w-100" type="submit" name="loginbtn">Login</button>
            </div>
        </form>

    </div>

    <?php if (isset($error_message)): ?>
        <div class="position-absolute bottom-0 mb-4 alert alert-danger" role="alert" style="width: 350px;">
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>

</body>

</html>