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

    header("Location: index.php");
    exit;
}


// =====================================
// CEK ID
// =====================================

if (
    !isset($_GET['id']) ||
    empty($_GET['id'])
) {

    header("Location: user.php");
    exit;
}


$id = $_GET['id'];


// =====================================
// AMBIL DATA
// =====================================

$stmt = $con->prepare(
    "SELECT id, nama, email, role
     FROM user
     WHERE id = ?"
);

$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);


// =====================================
// CEK DATA
// =====================================

if (!$data) {

    echo "<script>

        alert('Data user tidak ditemukan.');

        window.location.href =
            'user.php';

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

    <title>Edit User - SI4B</title>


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

            padding: 14px 18px;

        }


        .form-label {

            font-weight: 500;

        }


        .form-control,
        .form-select {

            border-radius: 6px;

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

            Edit User

        </div>


        <div class="card-body">


            <form
                action="user_update.php"
                method="POST">


                <!-- ID -->

                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars($data['id']); ?>">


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


                <!-- PASSWORD -->

                <div class="mb-3">

                    <label class="form-label">

                        Password Baru

                    </label>


                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Kosongkan jika tidak diubah">


                    <small class="text-muted">

                        Kosongkan jika password
                        tidak ingin diubah.

                    </small>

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


                        <option
                            value="Admin"
                            <?= $data['role'] === 'Admin'
                                ? 'selected'
                                : ''; ?>>

                            Admin

                        </option>


                        <option
                            value="User"
                            <?= $data['role'] === 'User'
                                ? 'selected'
                                : ''; ?>>

                            User

                        </option>


                    </select>

                </div>


                <!-- TOMBOL -->

                <button
                    type="submit"
                    name="update"
                    class="btn btn-success">

                    Update

                </button>


                <a
                    href="user.php"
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