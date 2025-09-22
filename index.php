<?php

require_once 'Mahasiswa.php';
require_once 'Kelas.php';
require_once 'Beasiswa.php';

$mhs1 = new Mahasiswa(1, "Amanda", "123456789", "Teknik Informatika", "amanda@example.com", "foto_amanda.jpg");


$mhs2 = new MhsBeasiswa();
$mhs2->setId(2);
$mhs2->setNama("Budi");
$mhs2->setNim("987654321");
$mhs2->setJurusan("Sistem Informasi");
$mhs2->setEmail("budi@example.com");
$mhs2->setFoto("foto_budi.jpg");
$mhs2->setIpk(3.8);
$mhs2->setJenisBeasiswa("Silver");


$mhs3 = new MhsBeasiswa(3, "Cindy", "456789123", "Teknik Informatika", "cindy@example.com", "foto_cindy.jpg", 3.9, "Gold");

$kelas1 = new Kelas("605", $mhs1);
$kelas2 = new Kelas("604", $mhs2);
$kelas3 = new Kelas("603", $mhs3);


echo "<h2>Data Kelas:</h2>";
$kelas1->tampilkanKelas();
$kelas2->tampilkanKelas();
$kelas3->tampilkanKelas();