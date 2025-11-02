<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: trait.php
 * Fayl yaratilgan: 02.11.2025 23:21
 * Maqsad: Trait - bu 1 nechta classda ishlatiladigan kodni bo'lishish usuli
 */

trait HelloTrait
{
    public function sayHello(): void
    {
        echo "Salom ey buyuk dasturchi! \n";
    }
}

trait ByeTrait
{
    public function sayBye(): void
    {
        echo "Ko'rishguncha ey buyuk dasturchi! \n";
    }
}

class Person
{
    use HelloTrait, ByeTrait;
}

$p = new Person();
$p->sayHello();     // Salom ey buyuk dasturchi!
$p->sayBye();       // Ko'rishguncha ey buyuk dasturchi!

/**
 * trait    -   qayta ishlatildigan kod
 * use      -   trait ni class ichiga kiritish
 * class Person     -    trait lardan foydalanish
 */