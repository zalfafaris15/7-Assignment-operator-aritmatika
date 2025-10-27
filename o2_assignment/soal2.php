<?php
$jumlahUang = 1575250;
$sisa = $jumlahUang;

// Keterangan:
// $a -> variabel yang menyatakan jumlah pecahan Rp. 100.000,-
// $b -> variabel yang menyatakan jumlah pecahan Rp. 50.000,-
// $c -> variabel yang menyatakan jumlah pecahan Rp. 20.000,-
// $d -> variabel yang menyatakan jumlah pecahan Rp. 5.000,-
// $e -> variabel yang menyatakan jumlah pecahan Rp. 100,-
// $f -> variabel yang menyatakan jumlah pecahan Rp. 50,-

// Menghitung pecahan Rp. 100.000
$a = (int)($sisa / 100000);
$sisa = $sisa % 100000;

// Menghitung pecahan Rp. 50.000
$b = (int)($sisa / 50000);
$sisa = $sisa % 50000;

// Menghitung pecahan Rp. 20.000
$c = (int)($sisa / 20000);
$sisa = $sisa % 20000;

// Menghitung pecahan Rp. 5.000
$d = (int)($sisa / 5000);
$sisa = $sisa % 5000;

// Menghitung pecahan Rp. 100
$e = (int)($sisa / 100);
$sisa = $sisa % 100;

// Menghitung pecahan Rp. 50
$f = (int)($sisa / 50);

echo "Jumlah Rp. 100.000 : ".$a."<br />";
echo "Jumlah Rp. 50.000 : ".$b."<br />";
echo "Jumlah Rp. 20.000 : ".$c."<br />";
echo "Jumlah Rp. 5.000 : ".$d."<br />";
echo "Jumlah Rp. 100 : ".$e."<br />";
echo "Jumlah Rp. 50 : ".$f."<br />";
?>