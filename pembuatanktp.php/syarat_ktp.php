<?php
//Azka Najmatusyakura (04)
//1.kondisi positif
$umur = 23; 
$dataLengkap = true; 
$statusWarga = "Indonesia"; 
$sudahBekerja = false;
$sudahMenikah = true;
$statusPelajar = true;


if ($umur >= 17) {
    echo "Boleh membuat KTP <hr>";
}
//2.kondisi negatif
if ($umur < 17) {
    echo "Tidak boleh membuat KTP <hr>";
}
//3.dua kondisi
if ($umur >= 17) {
    echo "Boleh membuat KTP <hr>";
} else {
    echo "Belum boleh membuat KTP <hr>";
}
//4.lebih dari dua kondisi (6 kondisi)
if ($umur >= 17) {
    echo "Boleh membuat KTP <hr>";
} elseif ($umur >= 15 && $umur <= 16) {
    echo "Sedang mempersiapkan pembuatan KTP <hr>";
} elseif ($umur >= 13 && $umur <= 14) {
    echo "Masih pelajar SMP <hr>";
} elseif ($umur >= 10 && $umur <= 12) {
    echo "Masih anak sekolah dasar <hr>";
} elseif ($umur >= 5 && $umur <= 9) {
    echo "Anak-anak <hr>";
} elseif ($umur < 5 && $umur >= 0) {
    echo "Balita <hr>";
} else {
    echo "Kondisi umur tidak dikenali <hr>";
}
//Cahaya Fitri Darmawan (06)
//5.kondisi bersarag (Nested)
if ($umur >= 17) {
    if ($dataLengkap) {
        echo "Boleh membuat KTP <hr>";
    } else {
        echo "Harus melengkapi data terlebih dahulu <hr>";
    }
} else {
    if ($umur >= 13 && $umur <= 16) {
        echo "Masih pelajar <hr>";
    } elseif ($umur < 13) {
        echo "Anak-anak <hr>";
    } else {
        echo "Kondisi umur tidak dikenali <hr>";
    }
}
//6.kondisi dengan syarat DAN (AND)
if ($umur >= 17 && $statusWarga == "Indonesia") {
    echo "Boleh membuat KTP<hr>";
} elseif ($umur >= 17 && $statusWarga != "Indonesia") {
    echo "Tidak bisa membuat KTP Indonesia<hr>";
} elseif ($umur < 17 && $statusWarga == "Indonesia") {
    echo "Belum boleh membuat KTP dan tetap bersekolah<hr>";
} elseif ($umur < 17 && $sudahBekerja) {
    echo "Belum boleh membuat KTP<hr>";
}
//7.kondisi dengan syarat ATAU (OR)
if ($umur >= 17 || $sudahMenikah) {
    echo "Boleh membuat KTP <hr>";
    } elseif ($umur < 17 || $statusPelajar) {
        echo "belum boleh membuat KTP <hr>";
    }
?>