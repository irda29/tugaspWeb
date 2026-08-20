<?php
require_once "config/koneksi.php";

$id          = $_POST['id'];
$nama        = $_POST['nama'];
$nim         = $_POST['nim'];
$jurusan     = $_POST['jurusan'];
$matakuliah  = $_POST['matakuliah'];
$uts         = $_POST['uts'];
$uas         = $_POST['uas'];
$kehadiran   = $_POST['kehadiran'];
$tugas       = $_POST['tugas'];

// Hitung nilai akhir
$nilai_akhir = ($uts * 0.20) +
               ($uas * 0.20) +
               ($kehadiran * 0.30) +
               ($tugas * 0.30);

// Grade
if ($nilai_akhir >= 80) {
    $grade = "A";
} elseif ($nilai_akhir >= 70) {
    $grade = "B";
} elseif ($nilai_akhir >= 60) {
    $grade = "C";
} elseif ($nilai_akhir >= 50) {
    $grade = "D";
} else {
    $grade = "E";
}

// Keterangan
if ($grade == "A" || $grade == "B" || $grade == "C") {
    $keterangan = "LULUS";
} else {
    $keterangan = "TIDAK LULUS";
}

// Update database
$sql = $con->prepare("
UPDATE nilai_mahasiswa
SET
nama=?,
nim=?,
jurusan=?,
matakuliah=?,
uts=?,
uas=?,
kehadiran=?,
tugas=?,
nilai_akhir=?,
grade=?,
keterangan=?
WHERE id=?
");

$update = $sql->execute([
    $nama,
    $nim,
    $jurusan,
    $matakuliah,
    $uts,
    $uas,
    $kehadiran,
    $tugas,
    $nilai_akhir,
    $grade,
    $keterangan,
    $id
]);

if ($update) {
    echo "<script>
    alert('Data berhasil diupdate');
    window.location='nilai.php';
    </script>";
} else {
    echo "<script>
    alert('Data gagal diupdate');
    window.history.back();
    </script>";
}
?>