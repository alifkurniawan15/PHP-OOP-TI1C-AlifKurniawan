<?php
interface hewan {
  public function fromFamily();
  public function bersuara();
}

class kucing implements hewan {
  public function fromFamily() {
    echo "From family: Felidae (Rseperti singa dan macan).<br>";
  }
  public function bersuara() {
    echo "suara: Meow.";
  }
}

class anjing implements hewan {
  public function fromFamily() {
    echo "From family: Canidae (seperti serigala).<br>";
  }
  public function bersuara() {
    echo "Sound: Woff.";
  }
}

echo "<h3>KUCING</h3>";
$kucing = new kucing();
$cat->fromFamily();
$cat->bersuara();

echo "<h3>ANJING</h3>";
$anjing = new anjing();
$anjing->fromFamily();
$anjing->bersuara();
?>