<?php
session_start();
// Tidak perlu require "koneksi.php" di sini karena ini hanya halaman pilihan/navigasi
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Jenis Login</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

    <style>
        body {
            /* Meniru tampilan pop-up di tengah layar (sama dengan login user) */
            background-image: url('img/background-stadium.jpg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .choice-card {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            max-width: 350px;
            width: 100%;
            text-align: center;
        }

        .choice-title {
            color: #ba0a0a;
            /* Warna utama (hijau) untuk kesatuan */
            font-weight: bold;
            margin-bottom: 25px;
        }

        .btn-pelanggan {
            background-color: #ba0a0a;
            /* Hijau seperti login user */
            color: #fff;
            padding: 12px 0;
            border-radius: 10px;
            font-weight: bold;
            font-size: 1.1rem;
            width: 100%;
            margin-bottom: 15px;
            border: none;
            transition: background-color 0.2s;
        }

        .btn-pelanggan:hover {
            background-color: #f38b8b;
        }

        .btn-admin {
            background-color: #ba0a0a;
            /* Merah seperti login admin */
            color: #fff;
            padding: 12px 0;
            border-radius: 10px;
            font-weight: bold;
            font-size: 1.1rem;
            width: 100%;
            border: none;
            transition: background-color 0.2s;
        }

        .btn-admin:hover {
            background-color: #f38b8b;
        }
    </style>
</head>

<body>
    <div class="choice-card">
        <h4 class="choice-title">Pilih Jenis Akun</h4>

        <a href="login.php" class="btn btn-pelanggan">
            Login Pelanggan
        </a>

        <a href="admin/login.php" class="btn btn-admin">
            Login Admin
        </a>
    </div>

    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>