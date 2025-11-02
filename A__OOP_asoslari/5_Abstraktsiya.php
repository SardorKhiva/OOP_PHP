<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: 5_Abstraktsiya.php
 * Fayl yaratilgan: 01.11.2025 17:21
 * Maqsad: Har bir sinf faqat kerakli narsani ko'rsatadi
 */

// shakl (abstract class)
abstract class Shape
{
    abstract public function area();
}

class Circle extends Shape
{
    private $r;

    public function __construct($r)
    {
        $this->r = $r;
    }

    public function area(): float
    {
        return pi() * $this->r ** 2;
    }
}

// kvadrat classi
class Square extends Shape
{
    private $a;

    public function __construct($a)
    {
        $this->a = $a;
    }

    public function area(): float
    {
        return $this->a * $this->a;
    }
}

$circle = new Circle(5);
$circle2 = new Circle(7);
$square = new Square(4);

echo "Aylana yuzi: " . $circle->area() . "\n";
echo "Kvadrat yuzi: " . $square->area() . "\n";

echo $circle->area() . PHP_EOL;  // 78.539816339745
echo $circle2->area() . PHP_EOL; // 153.9380400259

/**
 * abstract class   -   shablon sinf (to'liqmas)
 * abstract function    -   farzand class uni yozishi shart va unda tana bo'lmaydi
 * extends  -   meros olish
 * pi()     -   π = (3.14...)
 */
abstract class Animal
{
    abstract protected function speak();
}

class Dog extends Animal
{
    public function speak(): void
    {
        echo "Vov-vov!\n";
    }
}

class Cat extends Animal
{
    public function speak(): void
    {
        echo "Myov-myov\n";
    }
}

class Cow extends Animal
{
    public function speak(): void
    {
        echo "Mov-mov\n";
    }
}

$dog = new Dog();
$dog->speak();

$cat = new Cat();
$cat->speak();

$cow = new Cow();
$cow->speak();