<?php

session_start();

require_once 'config/koneksi.php';


// =====================================
// CEK LOGIN ADMIN
// =====================================

if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'Admin'
) {

    header("Location: index.php");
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

    <title>Data User - SI4B</title>


    <!-- Bootstrap -->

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


        .form-control,
        .form-select {

            border-radius: 6px;

        }


        .form-control:focus,
        .form-select:focus {

            border-color: #198754;

            box-shadow:
                0 0 0 0.15rem
                rgba(25, 135, 84, 0.15);

        }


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
    <!-- FORM TAMBAH USER -->
    <!-- ===================================== -->

    <div class="card shadow-sm mb-4">


        <div class="card-header bg-success text-white">

            Form User

        </div>


        <div class="card-body">


            <form
                action="user_simpan.php"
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


                <!-- PASSWORD -->

                <div class="mb-3">

                    <label class="form-label">

                        Password

                    </label>


                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required>

                </div>


                <!-- ROLE -->

                <div class="mb-3">

                    <label class="form-label">

                        Role

                    </label>


                    <select
                        name="role"
                        class="form-select"
                        required>


                        <option value="">

                            -- Pilih Role --

                        </option>


                        <option value="Admin">

                            Admin

                        </option>


                        <option value="User">

                            User

                        </option>


                    </select>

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
    <!-- DATA USER -->
    <!-- ===================================== -->

    <div class="card shadow-sm">


        <div class="card-header bg-success text-white">

            Data User

        </div>


        <div class="card-body">


            <div class="table-responsive">


                <table
                    class="table
                           table-bordered
                           table-striped
                           table-hover">


                    <thead
                        class="table-success text-center">


                        <tr>

                            <th>No</th>

                            <th>Nama</th>

                            <th>Email</th>

                            <th>Role</th>

                            <th>Aksi</th>

                        </tr>


                    </thead>


                    <tbody>


                        <?php

                        $no = 1;


                        $sql = $con->query(
                            "SELECT id, nama, email, role
                             FROM user
                             ORDER BY id DESC"
                        );


                        if ($sql->rowCount() > 0):


                            while (
                                $row =
                                $sql->fetch(PDO::FETCH_ASSOC)
                            ):

                        ?>


                            <tr>


                                <td class="text-center">

                                    <?= $no++; ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $row['nama']
                                    ); ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $row['email']
                                    ); ?>

                                </td>


                                <td class="text-center">

                                    <?= htmlspecialchars(
                                        $row['role']
                                    ); ?>

                                </td>


                                <td class="text-center">


                                    <!-- EDIT -->

                                    <a
                                        href="user_edit.php?id=<?= $row['id']; ?>"
                                        class="btn btn-warning btn-sm">

                                        Edit

                                    </a>


                                    <!-- HAPUS -->

                                    <a
                                        href="user_hapus.php?id=<?= $row['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus user ini?');">

                                        Hapus

                                    </a>


                                </td>


                            </tr>


                        <?php

                            endwhile;

                        else:

                        ?>


                            <tr>

                                <td
                                    colspan="5"
                                    class="text-center text-muted">

                                    Belum ada data user.

                                </td>

                            </tr>


                        <?php endif; ?>


                    </tbody>


                </table>


            </div>

        </div>

    </div>


</div>


<script
    src="js/bootstrap.bundle.min.js">
</script>


</body>

</html>