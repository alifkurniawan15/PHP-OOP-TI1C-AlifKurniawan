<?php
trait pesan1 {
  public function psn1() {
    echo "PHP OOP menyenangkan! ";
  }
}

trait pesan2 {
  public function psn2() {
    echo "Traits mengelolah duplikat!";
  }
}

class Welcome {
  use pesan1;
}

class Welcome2 {
  use pesan1, pesan2;
}

$obj = new Welcome();
$obj->psn1();
echo "<br>";

$obj2 = new Welcome2();
$obj2->psn1();
$obj2->psn2();
?>