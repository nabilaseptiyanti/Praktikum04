<?php
include "koneksi.php";

if(isset($_POST['username']) && isset($_POST['password'])){

$username = $_POST['username'];
$password = $_POST['password'];

mysqli_query($conn,"INSERT INTO users VALUES('', '$username','$password')");

echo "Registrasi berhasil";
echo "<br><a href='login.php'>Login disini";

}

?>