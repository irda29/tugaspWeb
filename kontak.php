<?php

session_start();

require_once 'config/koneksi.php';


// =====================================
// CEK LOGIN
// =====================================

if (empty($_SESSION['nama'])) {

    header("Location: login.php");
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

    <title>Kontak - SI4B</title>


    <!-- BOOTSTRAP -->

    <link
        rel="stylesheet"
        href="css/bootstrap.min.css">


    <style>

        body {

            background-color: #f5f5f5;

            margin: 0;

            padding: 0;

        }


        .container {

            max-width: 1140px;

        }


        /* ============================= */
        /* NAVBAR */
        /* ============================= */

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


        /* ============================= */
        /* CARD */
        /* ============================= */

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


        /* ============================= */
        /* FORM */
        /* ============================= */

        .form-label {

            font-weight: 500;

            margin-bottom: 6px;

        }


        .form-control {

            height: 42px;

            border-radius: 6px;

        }


        textarea.form-control {

            height: 120px;

            resize: vertical;

        }


        .form-control:focus {

            border-color: #198754;

            box-shadow:
                0 0 0 0.15rem
                rgba(25, 135, 84, 0.15);

        }


        /* ============================= */
        /* TABLE */
        /* ============================= */

        .table {

            margin-bottom: 0;

            font-size: 14px;

        }


        .table th {

            white-space: nowrap;

            vertical-align: middle;

        }


        .table td {

            vertical-align: middle;

        }


        /* ============================= */
        /* BUTTON */
        /* ============================= */

        .btn {

            border-radius: 6px;

        }


        .aksi {

            white-space: nowrap;

        }


        /* ============================= */
        /* MOBILE */
        /* ============================= */

        @media (max-width: 768px) {

            .container {

                width: 95%;

            }


            .card-body {

                padding: 15px;

            }


            .table {

                font-size: 13px;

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
    <!-- FORM KONTAK -->
    <!-- ===================================== -->

    <?php

    if (
        isset($_SESSION['role'])
        &&
        $_SESSION['role'] === 'Admin'
    ):

    ?>


    <div class="card shadow-sm mb-4">


        <div class="card-header bg-success text-white">

            Form Kontak

        </div>


        <div class="card-body">


            <form
                action="kontak_simpan.php"
                method="POST">


                <!-- NAMA -->

                <div class="mb-3">

                    <label class="form-label">

                        Nama

                    </label>


                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan nama"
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
                        placeholder="Masukkan email"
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
                        placeholder="Masukkan subjek"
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
                        placeholder="Masukkan pesan"
                        required></textarea>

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


    <?php endif; ?>


    <!-- ===================================== -->
    <!-- DATA KONTAK -->
    <!-- ===================================== -->

    <div class="card shadow-sm">


        <div class="card-header bg-success text-white">

            Data Kontak

        </div>


        <div class="card-body">


            <div class="table-responsive">


                <table
                    class="table
                           table-bordered
                           table-striped
                           table-hover
                           align-middle">


                    <thead
                        class="table-success text-center">

                        <tr>

                            <th>No</th>

                            <th>Nama</th>

                            <th>Email</th>

                            <th>Subjek</th>

                            <th>Pesan</th>

                            <th>Tanggal</th>

                            <?php

                            if (
                                isset($_SESSION['role'])
                                &&
                                $_SESSION['role'] === 'Admin'
                            ):

                            ?>

                                <th>Aksi</th>

                            <?php endif; ?>

                        </tr>

                    </thead>


                    <tbody>


                        <?php

                        $no = 1;


                        $sql = $con->query(
                            "SELECT *
                             FROM kontak
                             ORDER BY id DESC"
                        );


                        if ($sql->rowCount() > 0):


                            while (
                                $row =
                                $sql->fetch(PDO::FETCH_ASSOC)
                            ):

                        ?>


                            <tr>


                                <!-- NO -->

                                <td class="text-center">

                                    <?= $no++; ?>

                                </td>


                                <!-- NAMA -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['nama']
                                    ); ?>

                                </td>


                                <!-- EMAIL -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['email']
                                    ); ?>

                                </td>


                                <!-- SUBJEK -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['subjek']
                                    ); ?>

                                </td>


                                <!-- PESAN -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['pesan']
                                    ); ?>

                                </td>


                                <!-- TANGGAL -->

                                <td class="text-center">

                                    <?= htmlspecialchars(
                                        $row['created_at']
                                    ); ?>

                                </td>


                                <!-- AKSI -->

                                <?php

                                if (
                                    isset($_SESSION['role'])
                                    &&
                                    $_SESSION['role'] === 'Admin'
                                ):

                                ?>

                                <td
                                    class="text-center aksi">


                                    <!-- EDIT -->

                                    <a
                                        href="kontak_edit.php?id=<?= $row['id']; ?>"
                                        class="btn btn-warning btn-sm">

                                        Edit

                                    </a>


                                    <!-- HAPUS -->

                                    <a
                                        href="kontak_hapus.php?id=<?= $row['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data kontak ini?');">

                                        Hapus

                                    </a>


                                </td>

                                <?php endif; ?>


                            </tr>


                        <?php

                            endwhile;


                        else:

                        ?>


                            <tr>

                                <td
                                    colspan="7"
                                    class="text-center text-muted py-4">

                                    Belum ada data kontak.

                                </td>

                            </tr>


                        <?php endif; ?>


                    </tbody>

                </table>


            </div>

        </div>

    </div>


</div>


<!-- BOOTSTRAP JS -->

<script
    src="js/bootstrap.bundle.min.js">
</script>


</body>

</html>