<?php
session_start();
require_once 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Halaman Login</title>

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
            border-radius: 12px 12px 0 0 !important;
        }

        .login-card {
            max-width: 500px;
            margin: auto;
        }
    </style>

</head>

<body>

    <div class="container mt-5">

        <div class="login-card">

            <div class="card shadow">

                <!-- Header -->
                <div class="card-header bg-success text-white text-center">
                    Halaman Login
                </div>

                <!-- Body -->
                <div class="card-body">

                    <form action="ceklogin.php" method="POST">

                        <!-- Email -->
                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                id="email"
                                name="email"
                                class="form-control"
                                type="email"
                                placeholder="Masukkan email"
                                required>

                        </div>


                        <!-- Password -->
                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                id="password"
                                name="password"
                                class="form-control"
                                type="password"
                                placeholder="Masukkan password"
                                required>

                        </div>


                        <!-- Tombol Login -->
                        <div class="d-grid">

                            <button
                                name="login"
                                type="submit"
                                class="btn btn-success">

                                Login

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>