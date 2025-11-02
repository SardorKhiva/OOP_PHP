<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: Interface.php
 * Fayl yaratilgan: 02.11.2025 15:02
 * Maqsad: Interface (shartli shablon)
 * Tushuncha: Interface bu 'shartnoma'.
 * Kim uni ishlatsa, unda yozilgan metodlarni (qayta) yozishi shart.
 */

// Interface yaratamiz

interface AnimalSound
{
    public function makeSound();
}

// It - bu interface ni ishlatadi
class Dog implements AnimalSound
{
    public function makeSound(): void
    {
        echo "It: vov-vov\n";
    }
}

class Cat implements AnimalSound
{
    public function makeSound(): void
    {
        echo "Mushuk: myov-myov\n";
    }
}

// Hammasini chaqirish
$animals = [new Dog(), new Cat()];

foreach ($animals as $animal) {
    $animal->makeSound();
}

/**
 * interface    -   faqat metodlar nomi yoziladi (metod tanasi yo'q)
 * implements   =   interface ni ishlatadi
 * public function  -   ni har 1 class o'zi yozadi
 */
interface ShapeInterface
{
    public function area(): float;

    public function perimeter(): float;
}

class Circle implements ShapeInterface
{
    public float $r;  // doira radiusi

    public function __construct(float $r)
    {
        $this->r = $r;
    }

    public function area(): float
    {
        $S = pi() * $this->r * $this->r;  // pi * r * r
        return $S;
    }

    public function perimeter(): float
    {
        $C = 2 * pi() * $this->r;  // 2 * pi() * r
        return $C;
    }
}

class Square implements ShapeInterface
{
    public float $a;  // kvadrat yuzasi

    public function __construct(float $a)
    {
        $this->a = $a;
    }

    public function area(): float
    {
        return $this->a * $this->a;
    }

    public function perimeter(): float
    {
        return 4 * $this->a;
    }
}

$doira = new Circle(10);
echo "Doira perimetri: " . $doira->perimeter() . PHP_EOL;
echo "Doira yuzasi" . $doira->area() . PHP_EOL;

$kvadrat = new Square(12);
echo "Kvadrat perimetri: " . $kvadrat->perimeter() . PHP_EOL;
echo "Kvadrat yuzasi: " . $kvadrat->area() . PHP_EOL;