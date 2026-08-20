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

    header("Location: galeri.php");
    exit;
}


// =====================================
// CEK ID
// =====================================

if (
    !isset($_GET['id']) ||
    empty($_GET['id'])
) {

    header("Location: galeri.php");
    exit;
}


$id = $_GET['id'];


// =====================================
// AMBIL DATA GAMBAR
// =====================================

$stmt = $con->prepare(
    "SELECT gambar
     FROM galeri
     WHERE id = ?"
);

$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);


// =====================================
// CEK DATA
// =====================================

if (!$data) {

    echo "<script>

        alert(
            'Data galeri tidak ditemukan.'
        );

        window.location.href =
            'galeri.php';

    </script>";

    exit;
}


// =====================================
// HAPUS DATA DATABASE
// =====================================

$hapus = $con->prepare(
    "DELETE FROM galeri
     WHERE id = ?"
);

$hapus->execute([$id]);


// =====================================
// HAPUS FILE GAMBAR
// =====================================

if (!empty($data['gambar'])) {


    $file =
        'img/' .
        $data['gambar'];


    if (file_exists($file)) {

        unlink($file);

    }

}


// =====================================
// SELESAI
// =====================================

echo "<script>

    alert(
        'Data galeri berhasil dihapus.'
    );

    window.location.href =
        'galeri.php';

</script>";

exit;

?>