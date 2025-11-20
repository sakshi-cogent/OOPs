<?php
interface Resizable
{
    public function resize($percentage);
}
class Square implements Resizable
{
    public $side;
    public function __construct($side)
    {
        $this->side = $side;
    }

    public function resize($percentage)
    {
        $this->side += $this->side * $percentage / 100;
    }
}
$sq = new Square(10);
echo "Original Side : " . $sq->side . "<br>";
$sq->resize(100);
echo "Resized Side : " . $sq->side . "<br>";
