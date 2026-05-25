<?php
class Kartu {
    public $nama;
    protected $umur;
    private $password;

    function __construct($nama, $umur, $password) {
        $this->nama = $nama;
        $this->umur = $umur;
        $this->password = $password;
    }

    public function getUmur() {
        return $this->umur;
    }
}

$orang = new kartu("Imron", 20, "Imron123");
echo $orang->nama . "<br>";
echo $orang->getUmur() . "<br>";
?>