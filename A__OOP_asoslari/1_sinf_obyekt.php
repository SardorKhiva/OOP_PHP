<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: 1_sinf_obyekt.php
 * Fayl yaratilgan: 01.11.2025 15:41
 * Maqsad: OOP nima, nima uchun kerak va qanday ishlaydi
 */

// Oddiy class e'lon qilamiz
// Biz Car degan class yaratamiz
class Car
{
    public string $brand;  // mashina markasi
    public string $color;  // mashina rangi

//    Konstruktor - avtomatik chaqiriluvchi metod
    public function __construct($brand, $color)
    {
        $this->brand = $brand;
        $this->color = $color;
    }

//    Oddiy metod
// Bu mashina yurayotgani haqida aytadi
    public function drive(): void
    {
        echo "{$this->color} rangli {$this->brand} mashinasi harakatlanmoqda!\n";
    }
}

// Class dan obyekt yaratamiz
$myCar = new Car("Chevrolet", "Oq");
$car1 = new Car('Chevrolet', 'Oq');
$car2 = new Car('BMW', 'Qora');

$myCar->drive();    // Oq rangli Chevrolet mashinasi harakatlanmoqda!
$car1->drive();     // Oq rangli CHevrolet mashinasi harakatlanmoqda!
$car2->drive();     // Qora rangli BMW mashinasi harakatlanmoqda!

/*
 * class - obyekt (narsa) uchun  uchun qolip
 * object - class dan yaratilgan narsa, obyekt
 * public - boshqalar kirishiga ruxsat, hamma joydan ruxsat
 * $this - obyektni o'ziga ishora, shu obyektni o'zi
 * __construct() - obyekt yaratilganda avtomatik ishlovchi metod.
 * new - yangi obyekt yaratish
 */

class Dog
{
//    xususiyatlari
    public string $name;
    public string $color;

//    metodlari

    public function __construct(string $name, string $color)
    {
        $this->name = $name;
        $this->color = $color;
    }

    public function bark(): void
    {
        echo "$this->name nomli $this->color rangli it 'Vov-vov' deb huryapti" . PHP_EOL;
    }
}

$dog1 = new Dog('Doggy', 'oq');
$dog1->bark();