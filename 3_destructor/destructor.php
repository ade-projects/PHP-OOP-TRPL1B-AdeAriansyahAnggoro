<?php
class Fruit {
  public $name;
  public $color;

// constructor
  function __construct($name, $color) {
    $this->name = $name;
    $this->color = $color;
  }

// destructor
  function __destruct() {
    echo "Name: " . $this->name . ". Color: " . $this->color .".<br>";
  }
}

$apple = new Fruit('Apple', 'Red');
$banana = new Fruit('Banana', 'Yellow');
?>