<?php

///// PERCABANGAN IF, ELSE, ELSEIF /////
echo "<h1>PERCABANGAN IF, ELSE, ELSEIF</h1>";

// no 1
echo "1. Buat sebuah program PHP untuk menentukan apakah nilai ujian seorang siswa lulus atau tidak lulus. Siswa dinyatakan lulus jika nilainya 70 atau lebih, dan tidak lulus jika kurang dari 70.<br><br>";

$nilaiNya = 70;
echo "Nilai = $nilaiNya<br>";
if($nilaiNya >= 70){
    echo "Selamat anda LULUS!!";
}  else {
    echo "Maaf anda TIDAK LULUS..";
}

echo "<hr>";

// no 2
echo "2. Buat sebuah program PHP untuk menentukan kategori nilai berdasarkan ketentuan berikut:<br><br>";
echo "Nilai 85 – 100 : Sangat Baik<br>";
echo "Nilai 70 – 84 : Baik<br>";
echo "Nilai 55 – 69 : Cukup<br>";
echo "Nilai di bawah 55 : Kurang<br><br>";

$nilai = 44;
echo "Nilai = $nilai<br>";
if($nilai >= 85){
    echo "Sangat Baik";
} elseif($nilai >= 70){
    echo "Baik";
} elseif($nilai >= 55){
    echo "Cukup";
} else {
    echo "Kurang";
}

echo "<hr>";

// no 3
echo "3. Buat sebuah program PHP untuk menentukan jenis bilangan dari sebuah angka:<br>";
echo "Jika bilangan lebih dari 0, tampilkan Bilangan Positif<br>";
echo "Jika bilangan kurang dari 0, tampilkan Bilangan Negatif<br>";
echo "Jika bilangan sama dengan 0, tampilkan Bilangan Nol<br><br>";

$angka = -2;
echo "Angka = $angka<br>";
if($angka > 0){
    echo "Bilangan Positif";
} elseif($angka < 0){
    echo "Bilangan Negatif";
}  elseif($angka == 0) {
    echo "Bilangan Nol";
}

echo "<hr>";

// no 4
echo "4. Buat sebuah program PHP untuk menentukan besar diskon belanja berdasarkan total belanja:<br>";
echo "Belanja di atas Rp500.000 mendapatkan diskon 20%<br>";
echo "Belanja di atas Rp250.000 mendapatkan diskon 10%<br>";
echo "Belanja di bawah atau sama dengan Rp250.000 tidak mendapatkan diskon<br><br>";

$totalBelanja = 400000;
echo "Total belanja anda sebesar Rp$totalBelanja<br>";
if($totalBelanja > 500000){
    echo "Selamat anda telah mendapatkan diskon sebesar 20%";
} elseif($totalBelanja > 250000){
    echo "Selamat anda telah mendapatkan diskon sebesar 10%";
} else {
    echo "Tidak mendapatkan diskon";
}

echo "<hr>";;

// no 5
echo "5. Buat sebuah program PHP untuk menentukan status usia seseorang berdasarkan umur:<br>";
echo "Umur di bawah 13 tahun: Anak-anak<br>";
echo "Umur 13 sampai 17 tahun: Remaja<br>";
echo "Umur 18 sampai 59 tahun: Dewasa<br>";
echo "Umur 60 tahun ke atas: Lansia<br><br>";

$umur = 16;
echo "Umur = $umur<br>";
if($umur < 13){
    echo "Anak-anak";
} elseif($umur <= 17){
    echo "Remaja";
} elseif($umur <= 59){
    echo "Dewasa";
} else {
    echo "Lansia";
}

echo "<hr>";

?>