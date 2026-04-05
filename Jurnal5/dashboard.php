<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
}
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard PASCER</title>
</head>

<body>

<h2>Dashboard PASCER (Pasar Cerdas)</h2>

<h3>Tambah Produk</h3>

<form method="POST" enctype="multipart/form-data">

Nama Produk :
<input type="text" name="produk">
<br><br>

Harga Produk :
<input type="text" name="harga">
<br><br>

Gambar Produk :
<input type="file" name="gambar">
<br><br>

<input type="submit" name="submit" value="Simpan Produk">

</form>

<hr>

<h3>Data Produk</h3>

<?php

if(isset($_POST['submit'])){

$produk = $_POST['produk'];
$harga = $_POST['harga'];

$nama_file = $_FILES['gambar']['name'];
$tmp_file = $_FILES['gambar']['tmp_name'];

$folder = "uploads/".$nama_file;

move_uploaded_file($tmp_file, $folder);

mysqli_query($conn,"INSERT INTO produk VALUES('', '$produk','$harga','$nama_file')");

}

$data = mysqli_query($conn,"SELECT * FROM produk");

while($d = mysqli_fetch_array($data)){

echo "Nama Produk : ".$d['nama_produk']."<br>";
echo "Harga Produk : ".$d['harga']."<br>";
echo "<img src='uploads/".$d['gambar']."' width='100'><br>";

echo "<a href='edit_produk.php?id=".$d['id']."'>Edit</a> | ";
echo "<a href='hapus_produk.php?id=".$d['id']."'>Hapus</a>";

echo "<br><br>";

}

?>

</body>
</html>