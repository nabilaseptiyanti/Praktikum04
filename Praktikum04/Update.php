<?php
include 'Koneksi.php';

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];

$sql = "UPDATE mahasiswa SET NIM=?, Nama=?, Jurusan=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $nim, $nama, $jurusan, $id);

$stmt->execute();

header("Location: index.php");
?>