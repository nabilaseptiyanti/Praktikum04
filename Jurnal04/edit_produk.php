<?php
include "Koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($data);

?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
</head>

<body>

<h2>Edit Produk</h2>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $d['id']; ?>">

Nama Produk :
<input type="text" name="produk" value="<?php echo $d['nama_produk']; ?>">
<br><br>

Harga Produk :
<input type="text" name="harga" value="<?php echo $d['harga']; ?>">
<br><br>

<input type="submit" value="Update Produk">

</form>

<?php

if(isset($_POST['produk']) && isset($_POST['harga'])){

$id = $_POST['id'];
$produk = $_POST['produk'];
$harga = $_POST['harga'];

mysqli_query($conn,"UPDATE produk SET nama_produk='$produk', harga='$harga' WHERE id='$id'");

header("Location: dashboard.php");

}

?>

</body>
</html>