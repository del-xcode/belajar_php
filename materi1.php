<?php

$nama = "Bang bojer";
$umur = 21;
$tinggi = 170;
$menikah = false;
$hobi = ["membaca","memanah"];

echo "nama saya $nama, umur saya $umur, tinggi saya $tinggi cm, status saya $menikah, hobi saya adalah $hobi[0], dan $hobi[1]";

echo "<br><br> =============================<br><br>";

//OPERATOR
$nilai1 = 5;
$nilai2 = 8;
$nilai3 = 9;
$nilai4 = 10;
$nilai5 = 12;

$hasil = $nilai1 + $nilai2 - $nilai3 * $nilai4 / $nilai5;

echo "hasil dari $nilai1 + $nilai2 - $nilai3 * $nilai4 / $nilai5 adalah $hasil";

//Percabangan

$nilai = 70;
if($nilai >= 85){
    echo "Grade A";
} else if($nilai >= 70){
    echo "Grade B";
} else if($nilai >= 50){
    echo "Grade C";
} else if($nilai >= 30){
    echo "Grade D";
} else {
    echo "Grade E";
}

echo "<br><br> =============================<br><br>";

// GANJIL & GENAP
$angka = 7;

if($angka % 2 == 0){
    echo "Angka $angka adalah GENAP";
} else {
    echo "Angka $angka adalah GANJIL";
}

?>
