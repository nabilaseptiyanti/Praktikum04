<?php
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

if (isset($_POST["submit"])) {

    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if ($check !== false) {

        if (file_exists($target_file)) {
            echo "File sudah ada.";
        } else {

            if ($_FILES["fileToUpload"]["size"] > 5000000) {
                echo "File terlalu besar.";
            } else {

                if ($imageFileType != "jpg" && $imageFileType != "png" && 
                    $imageFileType != "jpeg" && $imageFileType != "gif") {
                    echo "Format file tidak didukung.";
                } else {

                    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                        echo "File berhasil diupload.";
                    } else {
                        echo "Terjadi kesalahan saat upload.";
                    }

                }
            }
        }
    } else {
        echo "File bukan gambar.";
    }
}
?>