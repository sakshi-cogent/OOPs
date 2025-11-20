<!-- Create a parent class Vehicle with:
$brand, $model, $year
Method: start()
Create 2 child classes:
Car (extra property: $seats)
Motorcycle (extra property: $helmetIncluded) -->

<?php
abstract class Vehicle
{
    public $brand;
    public $model;
    public $year;

    public function __construct($brand, $model, $year)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
    }

    abstract  public function Start();
}
class Car extends Vehicle
{
    public $seat;
    public function __construct($brand, $model, $year, $seat)
    {
        parent::__construct($brand, $model, $year);
        $this->seat = $seat;
    }
    public function Start()
    {
        echo "Brand : " . $this->brand;
        echo "Model : " . $this->model;
        echo "Year : " . $this->year;
        echo "No. of seat : " . $this->seat;
        echo "Car started";
    }
}
class Motorcycle extends Vehicle
{
    public $helmetIncluded;
    public function __construct($brand, $model, $year, $helmetIncluded = 0)
    {
        parent::__construct($brand, $model, $year);
        $this->helmetIncluded = $helmetIncluded;
    }
    public function Start()
    {
        echo "Brand : " . $this->brand;
        echo "Model : " . $this->model;
        echo "Year : " . $this->year;
        echo "No. of helmet : " . $this->helmetIncluded;
        echo "Bike started";
    }
}
$c1 = new Car("tata", "Punch", 2023, 5);
$b1 = new Motorcycle("yamaha", "R12", 2020, 1);
$c1->Start();
echo "<br>";
$b1->Start();
?>