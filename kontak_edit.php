<?php

session_start();

require_once 'config/koneksi.php';


// =====================================
// CEK ADMIN
// =====================================

if (
    !isset($_SESSION['role'])
    ||
    $_SESSION['role'] !== 'Admin'
) {

    header("Location: kontak.php");
    exit;

}


// =====================================
// CEK ID
// =====================================

if (!isset($_GET['id'])) {

    header("Location: kontak.php");
    exit;

}


$id = $_GET['id'];


// =====================================
// AMBIL DATA
// =====================================

$sql = $con->prepare(
    "SELECT *
     FROM kontak
     WHERE id = ?"
);

$sql->execute([$id]);

$data = $sql->fetch(PDO::FETCH_ASSOC);


// =====================================
// CEK DATA
// =====================================

if (!$data) {

    echo "<script>

        alert('Data kontak tidak ditemukan.');

        window.location.href = 'kontak.php';

    </script>";

    exit;

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Edit Kontak - SI4B</title>

    <link
        rel="stylesheet"
        href="css/bootstrap.min.css">


    <style>

        body {

            background-color: #f5f5f5;

        }


        .container {

            max-width: 1140px;

        }


        .card {

            border: none;

            border-radius: 10px;

            overflow: hidden;

        }


        .card-header {

            font-size: 18px;

            font-weight: 600;

        }


        .form-control {

            border-radius: 6px;

        }


        textarea.form-control {

            height: 120px;

            resize: vertical;

        }


        .btn {

            border-radius: 6px;

        }

    </style>

</head>


<body>


<!-- MENU -->

<?php require_once 'config/menu.php'; ?>


<div class="container py-4">


    <div class="card shadow-sm">


        <div class="card-header bg-success text-white">

            Edit Kontak

        </div>


        <div class="card-body">


            <form
                action="kontak_update.php"
                method="POST">


                <!-- ID -->

                <input
                    type="hidden"
                    name="id"
                    value="<?= $data['id']; ?>">


                <!-- NAMA -->

                <div class="mb-3">

                    <label class="form-label">

                        Nama

                    </label>


                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="<?= htmlspecialchars($data['nama']); ?>"
                        required>

                </div>


                <!-- EMAIL -->

                <div class="mb-3">

                    <label class="form-label">

                        Email

                    </label>


                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($data['email']); ?>"
                        required>

                </div>


                <!-- SUBJEK -->

                <div class="mb-3">

                    <label class="form-label">

                        Subjek

                    </label>


                    <input
                        type="text"
                        name="subjek"
                        class="form-control"
                        value="<?= htmlspecialchars($data['subjek']); ?>"
                        required>

                </div>


                <!-- PESAN -->

                <div class="mb-3">

                    <label class="form-label">

                        Pesan

                    </label>


                    <textarea
                        name="pesan"
                        class="form-control"
                        required><?= htmlspecialchars($data['pesan']); ?></textarea>

                </div>


                <!-- TOMBOL -->

                <div class="d-flex gap-2">


                    <button
                        type="submit"
                        class="btn btn-success">

                        Update

                    </button>


                    <a
                        href="kontak.php"
                        class="btn btn-secondary">

                        Batal

                    </a>


                </div>


            </form>


        </div>

    </div>


</div>


<script
    src="js/bootstrap.bundle.min.js">
</script>


</body>

</html>