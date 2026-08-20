<?php
session_start();
require "koneksi.php";

$error = '';
$success = '';

// Proses Register (LOGIKA PHP TIDAK DIUBAH)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ... (Logika validasi dan insert database tetap sama) ...
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Semua field harus diisi!";
    } elseif (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak sama!";
    } else {
        $check = mysqli_query($con, "SELECT id FROM users WHERE username='$username'");

        if (mysqli_num_rows($check) > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = mysqli_query($con, "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')");

            if ($query) {
                $success = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
            } else {
                $error = "Registrasi gagal. Silakan coba lagi!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - WEB Kuliner</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            /* Background image dipertahankan untuk tampilan seperti image_730136.jpg */
            background-image: url('img/background-stadium.jpg');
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
            /* Menggunakan btn-login untuk konsistensi style, meskipun fungsinya 'Daftar' */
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
    </style>
</head>

<body>
    <div class="login-card">
        <div class="text-center">
            <h4 class="login-title">Daftar Akun Baru</h4>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username *"
                    value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                    required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password *" required>
            </div>

            <div class="mb-4">
                <input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi Password *" required>
            </div>

            <button type="submit" class="btn btn-login w-100 btn-lg mb-3">
                Daftar
            </button>

            <div class="text-center">
                <small>Sudah punya akun? <a href="login.php" class="login-title">Login</a></small>
            </div>
        </form>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>