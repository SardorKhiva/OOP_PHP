<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: 3_Inheritance_meros_olish.php
 * Fayl yaratilgan: 01.11.2025 17:02
 * Maqsad: Kodni qayta ishlash
 *                          Tushuncha:
 * "Meros" - bu "ota" classdagi narsalarni "farzand" classga berish.
 * Masalan, Hayvon classida umumiy narsalar bo'ladi (ism, ovoz),
 * It, Mushuk kabu farzand classlar undan "meros" oladi.
 */

// Ota class
class Animal
{
    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function makeSound(): void
    {
        echo "$this->name ovoz chiqardi!" . PHP_EOL;
    }
}

// farzand class - It
class Dog extends Animal
{
    public function makeSound(): void
    {
        echo "$this->name vov-vov deb ovoz chiqardi!\n";
    }
}

// Farzand class - Mushuk
class Cat extends Animal
{
    public function makeSound(): void
    {
        echo "$this->name miyovladi!" . PHP_EOL;
    }
}


// OByektlar hosil qilish
$dog = new Dog('Rex');
$cat = new Cat('Tom');

$dog->makeSound();
$cat->makeSound();

echo "\n######################################################\n\n";

class User
{
    protected string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}

class Admin extends User
{
    public function accesPanel(): string
    {
        return "$this->name admin panelga kirdi\n";
    }
}

$admin = new Admin("Sardor");
$admin2 = new Admin('Mahmud');

echo $admin->accesPanel();  // Sardor admin panelga kirdi
echo $admin2->accesPanel(); // mahmud admin panelga kirdi

/**
 * extends - kalit so'zi orqali ota sinfdan meros olinadi
 * __construct() - obyekt yaratilganda ishlaydi
 * parent - Ota classni bildiradi
 */
class Transport
{
    protected string $manufacturer;  // transport ishlab chiqaruvchisi
    protected string $model;         // transport modeli
    protected int $speed = 0;        // transport tezligi
    protected int $maxSpeed;   // transport maksimal tezligi

    public function start(): void
    {
        echo "$this->model start oldi\n";
    }

    public function stop(): void
    {
        $this->speed = 0;
        echo "$this->model to'xtadi\n";
    }

    public function checkSpeed(): void  // tezlikni tekshiradi
    {
        echo "$this->model tezligi: $this->speed \n";
    }

    public function gaz(): void        // gaz beradi, tezlik++
    {
        if ($this->speed <= $this->maxSpeed) {  // max tezlikdan oshib ketmasin
            echo "$this->model tezligi oshirildi\n";
            $this->speed++;
        } else {
            echo "Maskimal tezlikni $this->maxSpeed dan oshira olmaysiz!\n";
        }
    }

    public function move(int $speed): void   // mashinani harakatlantirish
    {
//        tezlik max tezlikdan oshib ketmasin
        if ($speed <= $this->maxSpeed) {
            $this->speed = $speed;
            echo "$this->model $this->speed km/soat tezlikda harakatlanmoqda" . PHP_EOL;
        } else {
            echo "Kiritilgan tezlik maksimal tezlik $this->maxSpeed dan ko'p!\n";
        }

    }

    public function __construct(string $manufacturer, string $model, int $maxSpeed)
    {
        $this->manufacturer = $manufacturer;
        $this->model = $model;
        $this->maxSpeed = $maxSpeed;
    }
}

class Damas extends Transport
{
}

echo "\n######################################################\n\n";

$mashina1 = new Damas('Chevrolet', 'Damas', 250);
$mashina1->start();
$mashina1->move(50);
$mashina1->checkSpeed();
$mashina1->stop();
$mashina1->checkSpeed();
$mashina1->gaz();
$mashina1->checkSpeed();
$mashina1->move(200);
$mashina1->checkSpeed();
$mashina1->gaz();
$mashina1->checkSpeed();