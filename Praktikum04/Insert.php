<?php
include 'Koneksi.php';

// ambil data dari form
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];

// query (SESUAI DATABASE KAMU YA!)
$sql = "INSERT INTO mahasiswa (NIM, Nama, Jurusan) VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nim, $nama, $jurusan);

if ($stmt->execute()) {
    echo "Data berhasil ditambahkan";
} else {
    echo "Data gagal ditambahkan";
}
?>