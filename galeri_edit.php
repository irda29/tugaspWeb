<?php

session_start();

require_once 'config/koneksi.php';


// =====================================
// CEK ADMIN
// =====================================

if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'Admin'
) {

    header("Location: galeri.php");
    exit;
}


// =====================================
// CEK ID
// =====================================

if (
    !isset($_GET['id']) ||
    empty($_GET['id'])
) {

    echo "<script>

        alert('ID galeri tidak ditemukan.');

        window.location.href = 'galeri.php';

    </script>";

    exit;
}


$id = $_GET['id'];


// =====================================
// AMBIL DATA
// =====================================

$stmt = $con->prepare(
    "SELECT *
     FROM galeri
     WHERE id = ?"
);

$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);


// =====================================
// CEK DATA
// =====================================

if (!$data) {

    echo "<script>

        alert('Data galeri tidak ditemukan.');

        window.location.href = 'galeri.php';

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

    <title>Edit Galeri - SI4B</title>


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


        .gambar-lama {

            width: 250px;

            height: 180px;

            object-fit: cover;

            border-radius: 8px;

            border: 1px solid #ddd;

        }


        .btn {

            border-radius: 6px;

        }

    </style>

</head>


<body>


<?php require_once 'config/menu.php'; ?>


<div class="container py-4">


    <div class="card shadow-sm">


        <div class="card-header bg-success text-white">

            Edit Galeri

        </div>


        <div class="card-body">


            <form
                action="galeri_update.php"
                method="POST"
                enctype="multipart/form-data">


                <!-- ID -->

                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars($data['id']); ?>">


                <!-- GAMBAR LAMA -->

                <div class="mb-3">

                    <label class="form-label">

                        Gambar Saat Ini

                    </label>

                    <br>

                    <img
                        src="img/<?= htmlspecialchars($data['gambar']); ?>"
                        class="gambar-lama"
                        alt="Gambar">

                </div>


                <!-- GAMBAR BARU -->

                <div class="mb-3">

                    <label class="form-label">

                        Ganti Gambar

                    </label>


                    <input
                        type="file"
                        name="gambar"
                        class="form-control"
                        accept=".jpg,.jpeg,.png">


                    <small class="text-muted">

                        Kosongkan jika tidak ingin
                        mengganti gambar.

                    </small>

                </div>


                <!-- CAPTION -->

                <div class="mb-3">

                    <label class="form-label">

                        Caption

                    </label>


                    <input
                        type="text"
                        name="caption"
                        class="form-control"
                        value="<?= htmlspecialchars($data['caption']); ?>"
                        required>

                </div>


                <!-- TOMBOL -->

                <button
                    type="submit"
                    name="update"
                    class="btn btn-success">

                    Update

                </button>


                <a
                    href="galeri.php"
                    class="btn btn-secondary">

                    Batal

                </a>


            </form>

        </div>

    </div>

</div>


<script
    src="js/bootstrap.bundle.min.js">
</script>


</body>

</html>