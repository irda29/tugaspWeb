<?php
require_once "config/koneksi.php";

$id = $_GET['id'];

$sql = $con->prepare("SELECT * FROM nilai_mahasiswa WHERE id = ?");
$sql->execute([$id]);
$data = $sql->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Data tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-warning text-dark">
<h4>Edit Data Mahasiswa</h4>
</div>

<div class="card-body">

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control"
value="<?= $data['nama']; ?>" required>
</div>

<div class="mb-3">
<label>NIM</label>
<input type="text" name="nim" class="form-control"
value="<?= $data['nim']; ?>" required>
</div>

<div class="mb-3">
<label>Jurusan</label>

<select name="jurusan" class="form-select" required>

<option <?= ($data['jurusan']=="Sistem Informasi")?"selected":""; ?>>
Sistem Informasi
</option>

<option <?= ($data['jurusan']=="Teknik Informatika")?"selected":""; ?>>
Teknik Informatika
</option>

</select>

</div>

<div class="mb-3">
<label>Mata Kuliah</label>

<select name="matakuliah" class="form-select" required>

<option <?= ($data['matakuliah']=="Pengembangan Web")?"selected":""; ?>>
Pengembangan Web
</option>

<option <?= ($data['matakuliah']=="Pemrograman Basis Data")?"selected":""; ?>>
Pemrograman Basis Data
</option>

<option <?= ($data['matakuliah']=="Pemrograman Mobile")?"selected":""; ?>>
Pemrograman Mobile
</option>

<option <?= ($data['matakuliah']=="Pemodelan Sistem Informasi")?"selected":""; ?>>
Pemodelan Sistem Informasi
</option>

<option <?= ($data['matakuliah']=="Konsep Jaringan Komputer")?"selected":""; ?>>
Konsep Jaringan Komputer
</option>

</select>

</div>

<div class="mb-3">
<label>UTS</label>
<input type="number" name="uts" class="form-control"
value="<?= $data['uts']; ?>" required>
</div>

<div class="mb-3">
<label>UAS</label>
<input type="number" name="uas" class="form-control"
value="<?= $data['uas']; ?>" required>
</div>

<div class="mb-3">
<label>Kehadiran</label>
<input type="number" name="kehadiran" class="form-control"
value="<?= $data['kehadiran']; ?>" required>
</div>

<div class="mb-3">
<label>Tugas</label>
<input type="number" name="tugas" class="form-control"
value="<?= $data['tugas']; ?>" required>
</div>

<button type="submit" class="btn btn-success">
<i class="bi bi-save"></i> Update
</button>

<a href="index.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

</div>

</body>
</html>