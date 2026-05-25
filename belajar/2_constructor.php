<?php
class pekerja {
    public $nama;
    public $devisi;

    function __construct($nama, $devisi) {
        $this->nama = $nama;
        $this->nim = $devisi;
    }

    public function get_details() {
        echo "Nama: " . $this->nama . " Devisi: " . $this->devisi . "<br>";
    }
}

$kantoran = new pekerja("Dodi", "Marketing");
$kantoran->get_details();
?>