<!DOCTYPE html>
<html>
<head>
    <title>Upload File</title>
</head>
<body>

<form action="upload.php" method="POST" enctype="multipart/form-data">
    Pilih gambar:
    <input type="file" name="fileToUpload" accept="image/*">
    <input type="submit" name="submit" value="Upload Image">
</form>

</body>
</html>