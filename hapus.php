<?php
require_once "config/koneksi.php";

$id = $_GET['id'];

$sql = $con->prepare("DELETE FROM nilai_mahasiswa WHERE id = ?");
$sql->execute([$id]);

header("Location: nilai.php");
exit;
?>