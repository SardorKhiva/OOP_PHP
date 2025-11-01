<?php

class Car
{
    public $brand;
    public $model;

    public function __construct($brand, $model)
    {
        $this->brand = $brand;
        $this->model = $model;
    }

    public function drive()
    {
        echo "Mashina yuryabdi\n";
    }
}

class ElectricCar extends Car
{
    public float $batteryCapacity;

    public function __construct($brand, $model, $batteryCapacity)
    {
        parent::__construct($brand, $model);  // ota classning constructorini chaqirish
        $this->batteryCapacity = $batteryCapacity;
    }

    public function charge()
    {
        echo "Mashinada {$this->batteryCapacity} kWh quvvat bor\n";
    }
}

$tesla = new ElectricCar("Tesla", "Model S", 100.0);
echo "Brend nomi: " . $tesla->brand . "\n";  // Tesla
echo "Modeli: " . $tesla->model . "\n";  // Model S
$tesla->drive();             // Mashina yuryabdi
$tesla->charge();            // Mashinada 100 kWh quvvat bor