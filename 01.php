<?php
class  Rectangle
{
    public $length;
    public  $width;

    public function area()
    {
        return $this->length * $this->width;
    }
    public function parameter()
    {
        return 2 * ($this->length + $this->width);
    }
}
$rect = new Rectangle();
$rect->length = 10;
$rect->width = 5;
echo "Area :" . $rect->area() . "<br>";
echo "Parameter :" . $rect->parameter() . "<br>";
