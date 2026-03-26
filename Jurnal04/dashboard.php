<?php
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

<form method="POST">

Nama Produk :
<input type="text" name="produk">
<br><br>

Harga Produk :
<input type="text" name="harga">
<br><br>

<input type="submit" value="Simpan Produk">

</form>

<hr>

<h3>Data Produk</h3>

<?php

if(isset($_POST['produk']) && isset($_POST['harga'])){

$produk = $_POST['produk'];
$harga = $_POST['harga'];

mysqli_query($conn,"INSERT INTO produk VALUES('', '$produk','$harga')");

}

$data = mysqli_query($conn,"SELECT * FROM produk");

while($d = mysqli_fetch_array($data)){

echo "Nama Produk : ".$d['nama_produk']."<br>";
echo "Harga Produk : ".$d['harga']."<br>";

echo "<a href='edit_produk.php?id=".$d['id']."'>Edit</a> | ";
echo "<a href='hapus_produk.php?id=".$d['id']."'>Hapus</a>";

echo "<br><br>";

}

?>

</body>
</html>