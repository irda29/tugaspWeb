<?php
require_once 'config/koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$matakuliah = $_POST['matakuliah'];
$uts = $_POST['uts'];
$uas = $_POST['uas'];
$kehadiran = $_POST['kehadiran'];
$tugas = $_POST['tugas'];

if (
    empty($nim) ||
    empty($nama) ||
    empty($jurusan) ||
    empty($matakuliah) ||
    $uts === "" ||
    $uas === "" ||
    $kehadiran === "" ||
    $tugas === ""
) {

    echo "<script>
            alert('Semua data harus diisi!');
            window.location='nilai.php';
          </script>";

    exit;
}

// Hitung Nilai Akhir
$nilai_akhir =
    ($uts * 0.20) +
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
} elseif ($grade == "D") {
    $keterangan = "PERBAIKAN";
} else {
    $keterangan = "TIDAK LULUS";
}

// Cek NIM
$cek = $con->prepare("SELECT * FROM nilai_mahasiswa WHERE nim=?");
$cek->execute([$nim]);

if ($cek->rowCount() > 0) {

    echo "<script>
            alert('NIM sudah terdaftar');
            window.location='index.php';
          </script>";

    exit;
}

// Simpan
$sql = $con->prepare("
INSERT INTO nilai_mahasiswa
(nim,nama,jurusan,matakuliah,uts,uas,kehadiran,tugas,nilai_akhir,grade,keterangan)
VALUES
(?,?,?,?,?,?,?,?,?,?,?)
");

$sql->execute([
    $nim,
    $nama,
    $jurusan,
    $matakuliah,
    $uts,
    $uas,
    $kehadiran,
    $tugas,
    $nilai_akhir,
    $grade,
    $keterangan
]);

echo "<script>
        alert('Data berhasil disimpan');
        window.location='nilai.php';
      </script>";

?>