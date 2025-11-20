<?php
abstract class Shape
{
    abstract public function CalculateArea();
}

class Triangle extends Shape
{
    public $height;
    public $base;

    public function __construct($height, $base)
    {
        $this->height = $height;
        $this->base = $base;
    }
    public function CalculateArea()
    {
        return 0.5 * $this->base * $this->height;
    }
}
class Rectangle extends Shape
{
    public $length;
    public $width;

    public function __construct($length, $width)
    {
        $this->length = $length;
        $this->width = $width;
    }
    public function CalculateArea()
    {
        return $this->length * $this->width;
    }
}

$t = new Triangle(10, 5);
echo "Triangle Area : " . $t->CalculateArea() . "<br>";
$r = new Rectangle(10, 5);
echo "Rectangle Area : " . $r->CalculateArea() . "<br>";
