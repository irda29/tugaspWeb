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

$nama = trim($_POST['nama'] ?? '');

$email = trim($_POST['email'] ?? '');

$password = $_POST['password'] ?? '';

$role = $_POST['role'] ?? '';


// =====================================
// VALIDASI
// =====================================

if (
    empty($nama) ||
    empty($email) ||
    empty($password) ||
    empty($role)
) {

    echo "<script>

        alert('Semua data harus diisi.');

        window.location.href =
            'user.php';

    </script>";

    exit;
}


// =====================================
// CEK EMAIL
// =====================================

$cek = $con->prepare(
    "SELECT id
     FROM user
     WHERE email = ?"
);

$cek->execute([$email]);


if ($cek->fetch()) {

    echo "<script>

        alert('Email sudah digunakan.');

        window.location.href =
            'user.php';

    </script>";

    exit;
}


// =====================================
// PASSWORD HASH
// =====================================

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);


// =====================================
// SIMPAN
// =====================================

$sql = $con->prepare(
    "INSERT INTO user
     (nama, email, password, role)
     VALUES (?, ?, ?, ?)"
);

$sql->execute([
    $nama,
    $email,
    $password_hash,
    $role
]);


// =====================================
// SELESAI
// =====================================

echo "<script>

    alert('User berhasil ditambahkan.');

    window.location.href =
        'user.php';

</script>";

exit;

?>