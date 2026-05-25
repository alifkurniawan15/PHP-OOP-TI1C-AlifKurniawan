<?php
class Tumbuhan {
  public $name;
  public $jenis;

  function __construct($name, $jenis) {
    $this->name = $name;
    $this->jenis = $jenis;
  }

  function __destruct() {
    echo "Nama: " . $this->nama . ". Jenis batang: " . $this->jenis .".<br>";
  }
}

$tumbuhan_1 = new tumbuhan('Kakao', 'keras');
$tumbuhan_2 = new tumbuhan('pisang', 'Berongga');
?>