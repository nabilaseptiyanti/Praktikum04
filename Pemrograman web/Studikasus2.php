<?php

$desimal = 25;

$hex = "";
$digitHex = "0123456789ABCDEF";

while($desimal > 0){

    $sisa = $desimal % 16;

    $hex = $digitHex[$sisa] . $hex;

    $desimal = floor($desimal / 16);
}

echo "Bilangan Desimal: 25 <br>";
echo "Hasil Hexadecimal: $hex";

?>