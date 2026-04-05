<?php
if (isset($_COOKIE["user"])) {
    echo "Value Cookie: " . $_COOKIE["user"];
} else {
    echo "Cookie tidak ditemukan.";
}
?>