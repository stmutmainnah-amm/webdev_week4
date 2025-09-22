<?php

require_once 'mhs.php';
class MhsBeasiswa extends Mahasiswa {
    private $ipk;
    private $jenisBeasiswa; 

    public function __construct($id= null, $nama= null, $nim= null, $jurusan= null, $email= null, $foto= null, $ipk= null, $jenisBeasiswa= null) {
        parent::__construct($id, $nama, $nim, $jurusan, $email, $foto);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }
    public function setIpk($ipk) {
        $this->ipk = $ipk;
    }
    public function getIpk() {
        return $this->ipk;
    }
    public function setJenisBeasiswa($jenisBeasiswa) {
        $this->jenisBeasiswa = $jenisBeasiswa;
    }
    public function getJenisBeasiswa() {
        return $this->jenisBeasiswa;
    }
    public function tampilkanData() {
        parent::tampilkanData();
        echo "IPK: " . $this->ipk . "<br>";
        echo "Beasiswa: " . $this->jenisBeasiswa . "<br><br>";
    }

    class Kelas {
        public Mahasiswa $mahasiswa;
        public $ruangKelas;
    
        // Konstruktor
        public function __construct($ruangKelas, Mahasiswa $mahasiswa) {
            $this->ruangKelas = $ruangKelas;
            $this->mahasiswa = $mahasiswa;
        }
    
        public function tampilkanKelas() {
            echo "Ruang Kelas: " . $this->ruangKelas . "<br>";
            echo "Mahasiswa:<br>";
            $this->mahasiswa->tampilkanData();
            echo "<hr>";
        }
    }
}