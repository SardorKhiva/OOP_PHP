<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: Cat.php
 * Fayl yaratilgan: 02.11.2025 14:37
 * Maqsad:
 */

use App\A__OOP_asoslari\Animal;

require_once 'Animal.php';

class Cat extends Animal
{
    public function speak(): void
    {
        echo "$this->name: Myov-myov!\n";
    }
}