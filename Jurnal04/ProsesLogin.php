<?php
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,"SELECT * FROM users 
WHERE username='$username' AND password='$password'");

$data = mysqli_num_rows($query);

if($data > 0){
    header("Location: dashboard.php");
}else{
    echo "Login gagal, username atau password salah";
}
?>