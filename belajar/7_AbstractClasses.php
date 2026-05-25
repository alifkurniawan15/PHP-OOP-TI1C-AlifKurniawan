<?php
abstract class ParentClass {
  abstract protected function panggilanNama($name);
}

class ChildClass extends ParentClass {
  public function panggilanNama($name) {
    if ($name == "Damar") {
      $panggilan = "Bapak";
    } elseif ($name == "Dewi") {
      $panggilan = "Ibu";
    } else {
      $panggilan = "";
    }
    return "$panggilan $name";
  }
}

$class = new ChildClass;
echo $class->panggilanNama("Damar");
echo "<br>";
echo $class->panggilanNama("Dewi");
echo "<br>";
echo $class->panggilanNama("Dodi");
?>