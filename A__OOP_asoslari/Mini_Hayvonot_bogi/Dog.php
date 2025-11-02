<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: Dog.php
 * Fayl yaratilgan: 02.11.2025 14:36
 * Maqsad:
 */

use App\A__OOP_asoslari\Animal;

require_once "Animal.php";

class Dog extends Animal
{
    public function speak()
    {
        echo "$this->name: Vov-vov! \n";
    }
}