<?php
session_start();
require_once 'config/koneksi.php';

if (empty($_SESSION['nama'])) {
    echo "<script>
            window.location.href = 'login.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
        body {
            background: #f5f5f5;
        }

        .card {
            border-radius: 12px;
            border: none;
        }

        .card-header {
            font-size: 20px;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <!-- MENU -->
    <?php require_once 'config/menu.php'; ?>


    <div class="container mt-4">

        <div class="card shadow">

            <div class="card-header bg-success text-white">
                Halaman Utama
            </div>

            <div class="card-body">

                <h3>
                    Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?>
                </h3>

                <p class="mb-3">
                    <?= htmlspecialchars($_SESSION['email']); ?>
                    |
                    <?= htmlspecialchars($_SESSION['role']); ?>
                </p>

                <a href="logout.php" class="btn btn-danger">
                    Logout
                </a>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>