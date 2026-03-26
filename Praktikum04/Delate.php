<?php
include 'Koneksi.php';

$id = $_GET['id'];

$sql = "DELETE FROM mahasiswa WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: index.php");
?>