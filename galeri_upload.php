<?php

require_once 'config/koneksi.php';

$caption = $_POST['caption'] ?? '';


// Cek apakah gambar dipilih
if (!isset($_FILES['gambar'])) {

    echo "<script>
            alert('Gambar belum dipilih.');
            window.location.href = 'galeri.php';
          </script>";

    exit;
}


// Cek error upload
if ($_FILES['gambar']['error'] != 0) {

    echo "<script>
            alert('Gagal upload gambar. Kode error: " . $_FILES['gambar']['error'] . "');
            window.location.href = 'galeri.php';
          </script>";

    exit;
}


// Ambil data file
$namaFile = $_FILES['gambar']['name'];
$tipeFile = $_FILES['gambar']['type'];
$tmpFile = $_FILES['gambar']['tmp_name'];
$ukuranFile = $_FILES['gambar']['size'];


// Cek data kosong
if (empty($caption) || empty($namaFile)) {

    echo "<script>
            alert('Data tidak boleh kosong.');
            window.location.href = 'galeri.php';
          </script>";

    exit;
}


// Cek tipe file
if ($tipeFile != "image/png" && $tipeFile != "image/jpeg") {

    echo "<script>
            alert('Tipe file tidak support. Gunakan JPG, JPEG, atau PNG.');
            window.location.href = 'galeri.php';
          </script>";

    exit;
}


// Cek ukuran file
if ($ukuranFile > 1000000) {

    echo "<script>
            alert('Ukuran file tidak boleh lebih dari 1 MB.');
            window.location.href = 'galeri.php';
          </script>";

    exit;
}


// Pastikan folder img ada
if (!is_dir('img')) {

    mkdir('img', 0777, true);

}


// Upload file
if (move_uploaded_file($tmpFile, "img/" . $namaFile)) {

    // Simpan ke database
    $simpan = $con->prepare(
        "INSERT INTO galeri (gambar, caption)
         VALUES (:gambar, :caption)"
    );

    $simpan->bindParam(':gambar', $namaFile);
    $simpan->bindParam(':caption', $caption);

    if ($simpan->execute()) {

        echo "<script>
                alert('File berhasil diupload.');
                window.location.href = 'galeri.php';
              </script>";

    } else {

        echo "<script>
                alert('File berhasil diupload tetapi gagal disimpan ke database.');
                window.location.href = 'galeri.php';
              </script>";
    }

} else {

    echo "<script>
            alert('File gagal diupload ke folder img.');
            window.location.href = 'galeri.php';
          </script>";
}

?>