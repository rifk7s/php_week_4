<?php

class Kelas {
    protected $ruangKelas;
    protected Mahasiswa $mahasiswa;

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

    public function tampilkanKelas()
    {
        echo "Ruang Kelas : " . $this->ruangKelas . "<br>";
        echo "Mahasiswa :<br>";
        if ($this->mahasiswa !== null) {
            $this->mahasiswa->tampilkanMahasiswa();
        } else {
            echo "Belum ada mahasiswa di kelas ini.<br><hr>";
        }
    }
}
