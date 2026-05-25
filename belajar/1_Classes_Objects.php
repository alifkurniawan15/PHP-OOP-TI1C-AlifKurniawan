<?php
class Buah {
  // Properties
  public $nama;
  public $warna;

  function set_details($nama, $warna) {
    $this->name = $nama;
    $this->color = $warna;
  }

  function get_details() {
    echo "Nama: " . $this->nama . ". Warna: " . $this->warna .".<br>";
  }
}

$buah_1 = new Buah ();
$buah_1->set_details('Jeruk','Orange');
$buah_1->get_details();

$buah_2 = new buah();
$buah_2->set_details('Pepaya','hijau');
$buah_2->get_details();
?>