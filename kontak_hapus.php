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
// CEK ID
// =====================================

if (!isset($_GET['id'])) {

    header("Location: kontak.php");
    exit;

}


$id = $_GET['id'];


// =====================================
// HAPUS DATA
// =====================================

$sql = $con->prepare(
    "DELETE FROM kontak
     WHERE id = ?"
);

$sql->execute([$id]);


// =====================================
// KEMBALI
// =====================================

echo "<script>

    alert('Data kontak berhasil dihapus.');

    window.location.href = 'kontak.php';

</script>";

exit;

?>