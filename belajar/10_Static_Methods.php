<?php
class A {
  public static function welcome() {
    echo "SELAMAT SIANG!";
  }
}

class B {
  public function pesan() {
    A::welcome();
  }
}

$obj = new B();
echo $obj -> pesan();
?>