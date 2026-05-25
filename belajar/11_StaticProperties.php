<?php
class pi {
  public static $value=3.14;
}

class x extends pi {
  public function xStatic() {
    return parent::$value;
  }
}

echo x::$value;

$x = new x();
echo $x->xStatic();
?>