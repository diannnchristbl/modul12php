<?php

$jumlah_bayar = 550000; 
$diskon = 0;


if ($jumlah_bayar >= 500000) {
    $diskon = 0.50; // 50%
} elseif ($jumlah_bayar >= 100000) {
    $diskon = 0.10; // 10%
} elseif ($jumlah_bayar >= 50000) {
    $diskon = 0.05; // 5%
} else {
    $diskon = 0;
}


$nominal_diskon = $jumlah_bayar * $diskon;
$total_akhir = $jumlah_bayar - $nominal_diskon;

echo "Total Belanja: Rp " . number_format($jumlah_bayar, 0, ',', '.') . "<br>";
echo "Diskon: " . ($diskon * 100) . "% (Rp " . number_format($nominal_diskon, 0, ',', '.') . ")<br>";
echo "--------------------------- <br>";
echo "Total yang harus dibayar: Rp " . number_format($total_akhir, 0, ',', '.');
?>