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
// CEK POST
// =====================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: kontak.php");
    exit;

}


// =====================================
// AMBIL DATA
// =====================================

$id = $_POST['id'] ?? '';

$nama = trim($_POST['nama'] ?? '');

$email = trim($_POST['email'] ?? '');

$subjek = trim($_POST['subjek'] ?? '');

$pesan = trim($_POST['pesan'] ?? '');


// =====================================
// UPDATE
// =====================================

$sql = $con->prepare(
    "UPDATE kontak SET
        nama = ?,
        email = ?,
        subjek = ?,
        pesan = ?
     WHERE id = ?"
);

$sql->execute([
    $nama,
    $email,
    $subjek,
    $pesan,
    $id
]);


// =====================================
// KEMBALI
// =====================================

echo "<script>

    alert('Data kontak berhasil diperbarui.');

    window.location.href = 'kontak.php';

</script>";

exit;

?>