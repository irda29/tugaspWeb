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

    <title>Data Nilai Mahasiswa - SI4B</title>


    <!-- ===================================== -->
    <!-- BOOTSTRAP -->
    <!-- ===================================== -->

    <link
        rel="stylesheet"
        href="css/bootstrap.min.css">


    <style>

        /* ============================= */
        /* BODY */
        /* ============================= */

        body {

            background-color: #f5f5f5;

            margin: 0;

            padding: 0;

        }


        /* ============================= */
        /* CONTAINER */
        /* ============================= */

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


        .form-control,
        .form-select {

            height: 42px;

            border-radius: 6px;

        }


        .form-control:focus,
        .form-select:focus {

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


        /* ============================= */
        /* AKSI */
        /* ============================= */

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
    <!-- FORM NILAI -->
    <!-- ===================================== -->

    <div class="card shadow-sm mb-4">


        <div class="card-header bg-success text-white">

            Form Nilai Mahasiswa

        </div>


        <div class="card-body">


            <form
                action="simpan.php"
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
                        placeholder="Masukkan nama mahasiswa"
                        required>

                </div>


                <!-- NIM -->

                <div class="mb-3">

                    <label class="form-label">

                        NIM

                    </label>

                    <input
                        type="text"
                        name="nim"
                        class="form-control"
                        placeholder="Masukkan NIM"
                        required>

                </div>


                <!-- JURUSAN -->

                <div class="mb-3">

                    <label class="form-label">

                        Jurusan

                    </label>

                    <select
                        name="jurusan"
                        class="form-select"
                        required>

                        <option value="">

                            -- Pilih Jurusan --

                        </option>

                        <option value="Sistem Informasi">

                            Sistem Informasi

                        </option>

                        <option value="Teknik Informatika">

                            Teknik Informatika

                        </option>

                    </select>

                </div>


                <!-- MATA KULIAH -->

                <div class="mb-3">

                    <label class="form-label">

                        Mata Kuliah

                    </label>

                    <select
                        name="matakuliah"
                        class="form-select"
                        required>

                        <option value="">

                            -- Pilih Mata Kuliah --

                        </option>

                        <option value="Pengembangan Web">

                            Pengembangan Web

                        </option>

                        <option value="Pemrograman Basis Data">

                            Pemrograman Basis Data

                        </option>

                        <option value="Pemrograman Mobile">

                            Pemrograman Mobile

                        </option>

                        <option value="Pemodelan Sistem Informasi">

                            Pemodelan Sistem Informasi

                        </option>

                        <option value="Konsep Jaringan Komputer">

                            Konsep Jaringan Komputer

                        </option>

                    </select>

                </div>


                <!-- UTS -->

                <div class="mb-3">

                    <label class="form-label">

                        UTS (20%)

                    </label>

                    <input
                        type="number"
                        name="uts"
                        class="form-control"
                        min="0"
                        max="100"
                        placeholder="0 - 100"
                        required>

                </div>


                <!-- UAS -->

                <div class="mb-3">

                    <label class="form-label">

                        UAS (20%)

                    </label>

                    <input
                        type="number"
                        name="uas"
                        class="form-control"
                        min="0"
                        max="100"
                        placeholder="0 - 100"
                        required>

                </div>


                <!-- KEHADIRAN -->

                <div class="mb-3">

                    <label class="form-label">

                        Kehadiran (30%)

                    </label>

                    <input
                        type="number"
                        name="kehadiran"
                        class="form-control"
                        min="0"
                        max="100"
                        placeholder="0 - 100"
                        required>

                </div>


                <!-- TUGAS -->

                <div class="mb-3">

                    <label class="form-label">

                        Tugas (30%)

                    </label>

                    <input
                        type="number"
                        name="tugas"
                        class="form-control"
                        min="0"
                        max="100"
                        placeholder="0 - 100"
                        required>

                </div>


                <!-- SIMPAN -->

                <div class="d-grid">

                    <button
                        type="submit"
                        class="btn btn-success">

                        Simpan

                    </button>

                </div>


            </form>

        </div>

    </div>


    <!-- ===================================== -->
    <!-- DATA NILAI -->
    <!-- ===================================== -->

    <div class="card shadow-sm">


        <div class="card-header bg-success text-white">

            Data Nilai Mahasiswa

        </div>


        <div class="card-body">


            <div class="table-responsive">


                <table
                    class="table table-bordered
                           table-striped
                           table-hover
                           align-middle">


                    <thead
                        class="table-success text-center">

                        <tr>

                            <th>No</th>

                            <th>Nama</th>

                            <th>NIM</th>

                            <th>Jurusan</th>

                            <th>Mata Kuliah</th>

                            <th>UTS</th>

                            <th>UAS</th>

                            <th>Kehadiran</th>

                            <th>Tugas</th>

                            <th>Nilai Akhir</th>

                            <th>Grade</th>

                            <th>Keterangan</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php

                        $no = 1;


                        $sql = $con->prepare(
                            "SELECT *
                             FROM nilai_mahasiswa
                             ORDER BY id DESC"
                        );


                        $sql->execute();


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


                                <!-- NIM -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['nim']
                                    ); ?>

                                </td>


                                <!-- JURUSAN -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['jurusan']
                                    ); ?>

                                </td>


                                <!-- MATA KULIAH -->

                                <td>

                                    <?= htmlspecialchars(
                                        $row['matakuliah']
                                    ); ?>

                                </td>


                                <!-- UTS -->

                                <td class="text-center">

                                    <?= $row['uts']; ?>

                                </td>


                                <!-- UAS -->

                                <td class="text-center">

                                    <?= $row['uas']; ?>

                                </td>


                                <!-- KEHADIRAN -->

                                <td class="text-center">

                                    <?= $row['kehadiran']; ?>

                                </td>


                                <!-- TUGAS -->

                                <td class="text-center">

                                    <?= $row['tugas']; ?>

                                </td>


                                <!-- NILAI AKHIR -->

                                <td class="text-center">

                                    <?= number_format(
                                        $row['nilai_akhir'],
                                        2
                                    ); ?>

                                </td>


                                <!-- GRADE -->

                                <td class="text-center">

                                    <strong>

                                        <?= htmlspecialchars(
                                            $row['grade']
                                        ); ?>

                                    </strong>

                                </td>


                                <!-- KETERANGAN -->

                                <td class="text-center">


                                    <?php if (
                                        $row['keterangan']
                                        == 'LULUS'
                                    ): ?>

                                        <span class="badge bg-success">

                                            LULUS

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">

                                            TIDAK LULUS

                                        </span>

                                    <?php endif; ?>


                                </td>


                                <!-- AKSI -->

                                <td class="text-center aksi">


                                    <a
                                        href="edit.php?id=<?= $row['id']; ?>"
                                        class="btn btn-warning btn-sm">

                                        Edit

                                    </a>


                                    <a
                                        href="hapus.php?id=<?= $row['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data?');">

                                        Hapus

                                    </a>


                                </td>


                            </tr>


                        <?php endwhile; ?>


                    </tbody>

                </table>

            </div>

        </div>

    </div>


</div>


<!-- ===================================== -->
<!-- BOOTSTRAP JS -->
<!-- ===================================== -->

<script
    src="js/bootstrap.bundle.min.js">
</script>


</body>

</html>