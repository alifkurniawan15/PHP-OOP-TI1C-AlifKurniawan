<?php
class Goodbye {
  const MESSAGE = "Terima kasih Sudah!";

  public function bye() {
    echo self::MESSAGE; // Access constant
  }
}

$goodbye = new Goodbye();
$goodbye->bye();
?>