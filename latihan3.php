<?php
$nilai = 82; 

if ($nilai >= 86 && $nilai <= 100) {
    $grade = "A";
    $keterangan = "Sangat Baik";
} elseif ($nilai >= 76 && $nilai <= 85) {
    $grade = "B";
    $keterangan = "Baik";
} elseif ($nilai >= 66 && $nilai <= 75) {
    $grade = "C";
    $keterangan = "Cukup";
} elseif ($nilai >= 0 && $nilai <= 65) {
    $grade = "D";
    $keterangan = "Kurang";
} else {
    echo "Pesan: Nilai Diluar Range";
    exit; 
}

echo "Nilai: $nilai <br>";
echo "Grade: $grade <br>";
echo "Keterangan: $keterangan";
?>