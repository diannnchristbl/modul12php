<?php
$nilai = 78; // Ganti nilai ini untuk mencoba

switch (true) {
    case ($nilai >= 86 && $nilai <= 100):
        $grade = "A";
        $keterangan = "Sangat Baik";
        break;
        
    case ($nilai >= 76 && $nilai <= 85):
        $grade = "B";
        $keterangan = "Baik";
        break;
        
    case ($nilai >= 66 && $nilai <= 75):
        $grade = "C";
        $keterangan = "Cukup";
        break;
        
    case ($nilai >= 0 && $nilai <= 65):
        $grade = "D";
        $keterangan = "Kurang";
        break;
        
    default:
        echo "Nilai Diluar Range";
        exit; // Menghentikan eksekusi jika nilai tidak valid
}

echo "Hasil Kelulusan Siswa:<br>";
echo "-------------------------<br>";
echo "Nilai: $nilai <br>";
echo "Grade: $grade <br>";
echo "Keterangan: $keterangan";
?>