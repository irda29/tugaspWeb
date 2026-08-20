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
// CEK POST
// =====================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: galeri.php");
    exit;
}


// =====================================
// DATA
// =====================================

$id = $_POST['id'] ?? '';

$caption = trim(
    $_POST['caption'] ?? ''
);


// =====================================
// AMBIL DATA LAMA
// =====================================

$stmt = $con->prepare(
    "SELECT *
     FROM galeri
     WHERE id = ?"
);

$stmt->execute([$id]);

$data = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$data) {

    echo "<script>

        alert('Data tidak ditemukan.');

        window.location.href = 'galeri.php';

    </script>";

    exit;
}


$gambar_lama = $data['gambar'];


// =====================================
// JIKA ADA GAMBAR BARU
// =====================================

if (
    isset($_FILES['gambar']) &&
    $_FILES['gambar']['error'] === 0
) {


    $nama_file =
        $_FILES['gambar']['name'];

    $tmp_file =
        $_FILES['gambar']['tmp_name'];

    $ukuran =
        $_FILES['gambar']['size'];


    // =================================
    // EXTENSION
    // =================================

    $extension = strtolower(
        pathinfo(
            $nama_file,
            PATHINFO_EXTENSION
        )
    );


    $extension_valid = [
        'jpg',
        'jpeg',
        'png'
    ];


    if (
        !in_array(
            $extension,
            $extension_valid
        )
    ) {

        echo "<script>

            alert(
                'Format gambar harus JPG, JPEG, atau PNG.'
            );

            window.location.href =
                'galeri_edit.php?id=$id';

        </script>";

        exit;
    }


    // =================================
    // UKURAN
    // =================================

    if (
        $ukuran >
        2 * 1024 * 1024
    ) {

        echo "<script>

            alert(
                'Ukuran gambar maksimal 2 MB.'
            );

            window.location.href =
                'galeri_edit.php?id=$id';

        </script>";

        exit;
    }


    // =================================
    // NAMA BARU
    // =================================

    $gambar_baru =
        time() . '_' .
        uniqid() . '.' .
        $extension;


    $folder = 'img/';


    // =================================
    // UPLOAD GAMBAR BARU
    // =================================

    if (
        !move_uploaded_file(
            $tmp_file,
            $folder . $gambar_baru
        )
    ) {

        echo "<script>

            alert(
                'Gambar gagal diupload.'
            );

            window.location.href =
                'galeri_edit.php?id=$id';

        </script>";

        exit;
    }


    // =================================
    // UPDATE DATABASE
    // =================================

    $update = $con->prepare(
        "UPDATE galeri
         SET gambar = ?,
             caption = ?
         WHERE id = ?"
    );


    $update->execute([
        $gambar_baru,
        $caption,
        $id
    ]);


    // =================================
    // HAPUS GAMBAR LAMA
    // =================================

    if (
        !empty($gambar_lama) &&
        file_exists(
            $folder . $gambar_lama
        )
    ) {

        unlink(
            $folder . $gambar_lama
        );

    }

}


// =====================================
// JIKA TIDAK GANTI GAMBAR
// =====================================

else {


    $update = $con->prepare(
        "UPDATE galeri
         SET caption = ?
         WHERE id = ?"
    );


    $update->execute([
        $caption,
        $id
    ]);

}


// =====================================
// SELESAI
// =====================================

echo "<script>

    alert(
        'Data galeri berhasil diperbarui.'
    );

    window.location.href =
        'galeri.php';

</script>";

exit;

?>