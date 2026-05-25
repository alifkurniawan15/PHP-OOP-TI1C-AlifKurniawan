<?php
class hewan {
    public $nama;

    function __construct($nama) {
        $this->nama = $nama;
    }

    public function makan() {
        echo $this->nama . " sedang makan<br>";
    }
}

class kucing extends hewan {
    public function mengeong() {
        echo $this->nama . " meow meow!!br>";
    }
}

$kucing = new kucing("Ahmad Kasirin");
$kucing->makan();
$kucing->mengeong();
?>