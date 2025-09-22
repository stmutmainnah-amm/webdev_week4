<?php
require_once 'mhs.php';

class Kelas {
    protected $ruangKelas;
    protected Mahasiswa $mahasiswa;

    // Konstruktor
    public function __construct($ruangKelas = null, Mahasiswa $mahasiswa = null) {
        $this->ruangKelas = $ruangKelas;
        $this->mahasiswa = $mahasiswa;
    }
    public function setRuangKelas($ruangKelas) {
        $this->ruangKelas = $ruangKelas;
    }
    public function getRuangKelas() {
        return $this->ruangKelas;
    }
    public function setMahasiswa(Mahasiswa $mhs) {
        $this->mahasiswa = $mhs;
    }
    public function getMahasiswa() {
        return $this->mahasiswa;
    }
    public function tampilkanKelas() {
        if ($this->mahasiswa) {
        echo "Ruang Kelas: " . $this->ruangKelas . "<br>";
        echo "Mahasiswa:<br>";
        $this->mahasiswa->tampilkanData();
    } else {
        echo "Tidak ada mahasiswa di kelas ini.<br>";
      }
        echo "<hr>";
    }
    }

