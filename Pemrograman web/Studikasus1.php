<?php

// nilai N
$N = 18; // bisa diganti sesuai contoh

// fungsi cek bilangan prima
function isPrime($num){
    if($num < 2) return false;

    $i = 2;
    while($i <= sqrt($num)){
        if($num % $i == 0){
            return false;
        }
        $i++;
    }
    return true;
}

// fungsi menghitung jumlah faktor
function countFactors($num){
    $count = 0;
    $i = 1;

    while($i <= sqrt($num)){
        if($num % $i == 0){
            if($i == $num/$i){
                $count++;
            }else{
                $count += 2;
            }
        }
        $i++;
    }

    return $count;
}

$bestP = 0;
$maxFactor = 0;

$p = 2;

while($p <= $N){

    if($N % $p == 0 && isPrime($p)){

        $totalEggs = $N * $p;

        $factors = countFactors($totalEggs);

        if($factors > $maxFactor){
            $maxFactor = $factors;
            $bestP = $p;
        }
    }

    $p++;
}

echo "Tipe telur terbaik: ".$bestP;

?>