<?php
echo "\tUser classi va obyektlari\n";
class User
{
    public string $name;

    // Constructor metodi
    public function __construct($name)
    {
        // $name parametridan qiymatni qabul qilib olamiz va name xususiyatiga o'rnatamiz
        $this->name = $name;  // shu obyekt, yangi hosil qilingan ondayoq uning name xususiyatini o'rnatish
    }
}

// Yangi User klassidan obyekt yaratish
// va constructor metodiga ism berish
$user = new User("Sa"); // Sa ismli yangi obyekt yaratish

// Yangi User klassidan yana bir obyekt yaratish
// va unga constructorsiz ism berish
$user2 = new User(''); // bo'sh ismli yangi obyekt yaratish, '' yozilmasa xatolik beradi
$user2->name = 'Ali';

echo $user->name . "\n";
echo $user2->name;
echo "\n\n";


echo "\tCar classi va obyektlari\n";
class Car
{
    public $color;

    // Constructor
    public function __construct($color)
    {
        $this->color = $color; // classdan obyekt hosil qilingan ondayoq uning color xususiyatini o'rnatish
    }
}

$car1 = new Car("Qizil"); // Qizil rangli yangi obyekt yaratish
$car2 = new Car('Qora'); // Qora rangli yangi obyekt yaratish

echo $car1->color . PHP_EOL; // Qizil
echo $car2->color . PHP_EOL; // Qora