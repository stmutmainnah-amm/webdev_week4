<?php 
require_once 'mhs.php';
require_once 'beasiswa.php';
require_once 'kelas.php';

// langsung menggunkan constructor
$mhs1 = new Mahasiswa(1, "Mutma", "123", "Informatika", "stmutmainnah@gmail,com", "Mutma.jpg", 3.5, "gold");

//isi lewat setter 
$mhs2 = new MhsBeasiswa();
$mhs2->setId(2);
$mhs2->setNama("Rachel");
$mhs2->setNim("456");
$mhs2->setJurusan("Manajemen");
$mhs2->setEmail("rachel@gmail.com");
$mhs2->setFoto("Y.jpg");
$mhs2->setIpk(3.9);
$mhs2->setJenisBeasiswa("Beasiswa Unggulan");

//masukkan ke kelas
$kelas1 = new Kelas("605", $mhs1);
$kelas2 = new Kelas("606", $mhs2);

// tampilkans
$kelas1->tampilkanKelas();
$kelas2->tampilkanKelas();
