<?php
include 'Koneksi.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM mahasiswa WHERE id=$id");
$row = $data->fetch_assoc();
?>

<h2>Edit Data</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    NIM: <input type="text" name="nim" value="<?php echo $row['NIM']; ?>"><br><br>
    Nama: <input type="text" name="nama" value="<?php echo $row['Nama']; ?>"><br><br>
    Jurusan: <input type="text" name="jurusan" value="<?php echo $row['Jurusan']; ?>"><br><br>

    <button type="submit">Update</button>
</form>