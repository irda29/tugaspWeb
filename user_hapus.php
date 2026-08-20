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
// CEGAH ADMIN MENGHAPUS DIRI SENDIRI
// =====================================

if (
    isset($_SESSION['id']) &&
    $_SESSION['id'] == $id
) {

    echo "<script>

        alert(
            'Anda tidak dapat menghapus akun sendiri.'
        );

        window.location.href =
            'user.php';

    </script>";

    exit;
}


// =====================================
// HAPUS DATA
// =====================================

$sql = $con->prepare(
    "DELETE FROM user
     WHERE id = ?"
);

$sql->execute([$id]);


// =====================================
// SELESAI
// =====================================

echo "<script>

    alert('User berhasil dihapus.');

    window.location.href =
        'user.php';

</script>";

exit;

?>