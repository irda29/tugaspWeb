<?php

session_start();

require_once 'config/koneksi.php';


// =====================================
// CEK LOGIN
// =====================================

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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Galeri - SI4B</title>


    <!-- Bootstrap -->

    <link
        rel="stylesheet"
        href="css/bootstrap.min.css">


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">


    <style>

        body {

            background-color: #f5f5f5;

            margin: 0;

            padding: 0;

        }


        .container {

            max-width: 1140px;

        }


        .navbar {

            min-height: 58px;

            box-shadow:
                0 3px 10px
                rgba(0, 0, 0, 0.10);

        }


        .navbar-brand {

            font-size: 21px;

            font-weight: bold;

            letter-spacing: 1px;

        }


        .navbar-nav .nav-link {

            padding: 8px 14px;

            font-size: 15px;

        }


        .navbar-nav .nav-link:hover {

            background-color:
                rgba(255, 255, 255, 0.12);

            border-radius: 6px;

        }


        .card {

            border: none;

            border-radius: 10px;

            overflow: hidden;

        }


        .card-header {

            font-size: 18px;

            font-weight: 600;

            padding: 14px 18px;

        }


        .card-body {

            padding: 20px;

        }


        .form-label {

            font-weight: 500;

        }


        .form-control {

            border-radius: 6px;

        }


        .form-control:focus {

            border-color: #198754;

            box-shadow:
                0 0 0 0.15rem
                rgba(25, 135, 84, 0.15);

        }


        .gallery-card {

            height: 100%;

            border-radius: 10px;

            overflow: hidden;

            transition: 0.2s;

        }


        .gallery-card:hover {

            transform: translateY(-3px);

            box-shadow:
                0 6px 18px
                rgba(0, 0, 0, 0.12);

        }


        .gallery-img {

            width: 100%;

            height: 220px;

            object-fit: cover;

            border-radius: 8px;

            display: block;

        }


        .gallery-caption {

            font-size: 15px;

            font-weight: 500;

            color: #333;

            min-height: 24px;

        }


        .btn {

            border-radius: 6px;

        }


        @media (max-width: 768px) {

            .container {

                max-width: 95%;

            }

            .card-body {

                padding: 15px;

            }

            .gallery-img {

                height: 200px;

            }

        }

    </style>

</head>


<body>


<!-- ===================================== -->
<!-- MENU -->
<!-- ===================================== -->

<?php require_once 'config/menu.php'; ?>


<!-- ===================================== -->
<!-- CONTENT -->
<!-- ===================================== -->

<div class="container py-4">


    <!-- ===================================== -->
    <!-- FORM TAMBAH GAMBAR -->
    <!-- ===================================== -->

    <div class="card shadow-sm mb-4">


        <div class="card-header bg-success text-white">

            Form Gambar

        </div>


        <div class="card-body">


            <form
                action="galeri_upload.php"
                method="POST"
                enctype="multipart/form-data">


                <!-- GAMBAR -->

                <div class="mb-3">

                    <label class="form-label">

                        Gambar

                    </label>


                    <input
                        type="file"
                        name="gambar"
                        class="form-control"
                        accept=".jpg,.jpeg,.png"
                        required>


                    <small class="text-muted">

                        Format yang diperbolehkan:
                        JPG, JPEG, PNG.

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
                        placeholder="Masukkan caption gambar"
                        required>

                </div>


                <!-- SIMPAN -->

                <div class="d-grid">

                    <button
                        type="submit"
                        name="simpan"
                        class="btn btn-success">

                        Simpan

                    </button>

                </div>


            </form>


        </div>

    </div>


    <!-- ===================================== -->
    <!-- DATA GALERI -->
    <!-- ===================================== -->

    <div class="card shadow-sm">


        <div class="card-header bg-success text-white">

            Galeri

        </div>


        <div class="card-body">


            <div class="row g-4">


                <?php

                $sql = $con->query(
                    "SELECT *
                     FROM galeri
                     ORDER BY id DESC"
                );


                if ($sql->rowCount() > 0):


                    while (
                        $row =
                        $sql->fetch(PDO::FETCH_ASSOC)
                    ):

                ?>


                    <div class="col-md-4 col-sm-6">


                        <div class="card gallery-card shadow-sm">


                            <div class="card-body">


                                <!-- GAMBAR -->

                                <img
                                    src="img/<?= htmlspecialchars(
                                        $row['gambar']
                                    ); ?>"
                                    alt="<?= htmlspecialchars(
                                        $row['caption']
                                    ); ?>"
                                    class="gallery-img">


                                <!-- CAPTION -->

                                <p
                                    class="gallery-caption
                                           text-center
                                           mt-3
                                           mb-0">

                                    <?= htmlspecialchars(
                                        $row['caption']
                                    ); ?>

                                </p>


                                <!-- ================================= -->
                                <!-- TOMBOL ADMIN -->
                                <!-- ================================= -->

                                <?php

                                if (
                                    isset($_SESSION['role'])
                                    &&
                                    $_SESSION['role'] === 'Admin'
                                ):

                                ?>

                                    <div
                                        class="d-flex
                                               justify-content-center
                                               gap-2
                                               mt-3">


                                        <!-- EDIT -->

                                        <a
                                            href="galeri_edit.php?id=<?= $row['id']; ?>"
                                            class="btn btn-warning btn-sm">

                                            Edit

                                        </a>


                                        <!-- HAPUS -->

                                        <a
                                            href="galeri_hapus.php?id=<?= $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus gambar ini?');">

                                            Hapus

                                        </a>


                                    </div>

                                <?php endif; ?>


                            </div>

                        </div>

                    </div>


                <?php

                    endwhile;

                else:

                ?>


                    <div class="col-12">


                        <div
                            class="text-center
                                   text-muted
                                   py-5">

                            <p class="mb-0">

                                Belum ada gambar di galeri.

                            </p>

                        </div>

                    </div>


                <?php endif; ?>


            </div>

        </div>

    </div>


</div>


<script
    src="js/bootstrap.bundle.min.js">
</script>


</body>

</html>