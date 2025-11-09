<?php
abstract class Shape {
    abstract public function area();
}

class Rectangle extends Shape {
    public $width;
    public $height;

    function __construct($w, $h) {
        $this->width = $w;
        $this->height = $h;
    }

    function area() {
        return $this->width * $this->height;
    }
}

class Circle extends Shape {
    public $radius;

    function __construct($r) {
        $this->radius = $r;
    }

    function area() {
        return 3.14 * $this->radius * $this->radius;
    }
}

$r1 = new Rectangle(4, 8);
$c1 = new Circle(5);

echo "Rectangle area: " . $r1->area() . "<br>";
echo "Circle area: " . $c1->area();
?>
