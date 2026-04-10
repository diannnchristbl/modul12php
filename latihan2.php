<?php
// menentukan variabel input
$nilai = "F";

if ($nilai == "M") {
    $jk = "LAKI-LAKI";
} elseif ($nilai == "F") {
    $jk = "WANITA";
} 
// menampilkan hasil
echo "Karena input adalah '$nilai', maka jenis kelamin : *$jk*";
?>