<?php
class Circle
{
    public $radius;
    public function area()
    {
        return pi() * $this->radius * $this->radius;
    }
    public function circumference()
    {
        return 2 * pi() * $this->radius;
    }
}

$c = new Circle();
$c->radius = 7;
echo "Area : " . $c->area() . "<br>";
echo "Circumference : " . $c->circumference() . "<br>";
