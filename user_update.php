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
// CEK POST
// =====================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: user.php");
    exit;
}


// =====================================
// AMBIL DATA
// =====================================

$id = $_POST['id'] ?? '';

$nama = trim(
    $_POST['nama'] ?? ''
);

$email = trim(
    $_POST['email'] ?? ''
);

$password = $_POST['password'] ?? '';

$role = $_POST['role'] ?? '';


// =====================================
// VALIDASI
// =====================================

if (
    empty($id) ||
    empty($nama) ||
    empty($email) ||
    empty($role)
) {

    echo "<script>

        alert('Data belum lengkap.');

        window.history.back();

    </script>";

    exit;
}


// =====================================
// CEK EMAIL
// =====================================

$cek = $con->prepare(
    "SELECT id
     FROM user
     WHERE email = ?
     AND id != ?"
);

$cek->execute([
    $email,
    $id
]);


if ($cek->fetch()) {

    echo "<script>

        alert('Email sudah digunakan user lain.');

        window.history.back();

    </script>";

    exit;
}


// =====================================
// JIKA PASSWORD DIUBAH
// =====================================

if (!empty($password)) {


    $password_hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    $sql = $con->prepare(
        "UPDATE user
         SET nama = ?,
             email = ?,
             password = ?,
             role = ?
         WHERE id = ?"
    );


    $sql->execute([
        $nama,
        $email,
        $password_hash,
        $role,
        $id
    ]);

}


// =====================================
// JIKA PASSWORD TIDAK DIUBAH
// =====================================

else {


    $sql = $con->prepare(
        "UPDATE user
         SET nama = ?,
             email = ?,
             role = ?
         WHERE id = ?"
    );


    $sql->execute([
        $nama,
        $email,
        $role,
        $id
    ]);

}


// =====================================
// SELESAI
// =====================================

echo "<script>

    alert('Data user berhasil diperbarui.');

    window.location.href =
        'user.php';

</script>";

exit;

?>