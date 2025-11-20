<?php
class Vehicles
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
    public function showDetails()
    {
        echo "Brand Name : " . $this->brand . "<br>";
        echo "Model Name : " . $this->model . "<br>";
        echo "Year Name : " . $this->year . "<br>";
    }
}
$car1 = new Vehicles("tata", "punch", 2020);
$car1->showDetails();
echo "<br>";
$car2 = new Vehicles("BMW", "S5", 2023);
$car2->showDetails();
