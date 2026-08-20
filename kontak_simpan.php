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
// CEK METHOD
// =====================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: kontak.php");
    exit;

}


// =====================================
// AMBIL DATA
// =====================================

$nama = trim($_POST['nama'] ?? '');

$email = trim($_POST['email'] ?? '');

$subjek = trim($_POST['subjek'] ?? '');

$pesan = trim($_POST['pesan'] ?? '');


// =====================================
// SIMPAN
// =====================================

$sql = $con->prepare(
    "INSERT INTO kontak
    (nama, email, subjek, pesan)
    VALUES (?, ?, ?, ?)"
);

$sql->execute([
    $nama,
    $email,
    $subjek,
    $pesan
]);


// =====================================
// KEMBALI
// =====================================

echo "<script>

    alert('Data kontak berhasil disimpan.');

    window.location.href = 'kontak.php';

</script>";

exit;

?>