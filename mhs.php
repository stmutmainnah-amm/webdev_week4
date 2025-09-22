<?php 
class Mahasiswa {
    protected $id, $nama, $jurusan, $email, $foto;

    // Konstruktor
    public function __construct($id= null, $nama= null, $nim= null, $jurusan= null, $email= null, $foto= null, $ipk= null, $jenisBeasiswa= null)
    {
        $this->id      = $id;
        $this->nama  = $nama;
        $this->nim    = $nim;
        $this->jurusan = $jurusan;
        $this->email   = $email;
        $this->foto    = $foto;
    }

    public function showdata()
    {
        echo "ID: " . $this->id . "<br>";
        echo "No Mhs: " . $this->no_mhs . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Jurusan: " . $this->jurusan . "<br>";
        echo "Email: " . $this->email . "<br>";
        echo "Foto: <img src='" . $this->foto . "' alt='img' width='100'><br>";
    }

public function setid ($id) {
    $this->id = $id;
}
public function getId() {
    return $this->id;
}
public function setNama($nama) {
    if (!is_string($nama)) {
        throw new Exception("Nama harus berupa string.");
    }
    $this->nama = $nama;
}
public function getNama() {
    return $this->nama;

}
public function setNim($nim) {
    $this->nim = $nim;
}
public function getNim() {
    return $this->nim;
}
public function setJurusan($jurusan) {
    $this->jurusan = $jurusan;
}

public function getJurusan() {
    return $this->jurusan;
}

public function setEmail($email) {
    $this->email = $email;
}

public function getEmail() {
    return $this->email;
}

public function setFoto($foto) {
    $this->foto = $foto;
}

public function getFoto() {
    return $this->foto;
}
public function tampilkanData() {
    echo "No. : " . $this->id . "<br>";
    echo "Nama: " . $this->nama . "<br>";
    echo "NIM: " . $this->nim . "<br>";
    echo "Jurusan: " . $this->jurusan . "<br>";
    echo "Email: " . $this->email . "<br>";
    echo "Foto: <img src='" . $this->foto . "' alt='img' width='100'><br>";
}
}