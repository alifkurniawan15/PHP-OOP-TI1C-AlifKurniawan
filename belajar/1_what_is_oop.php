<?php
class hewan {
    public $nama;
    public $makanan;

    public function Memakan() {
        echo $this->nama . " makan " . $this->makan . "<br>";
    }
}

$kucing = new hewan();
$kucing->nama = "Kucing";
$kucing->suara = "royal canin";
$kucing->Memakan();
?>