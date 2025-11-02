<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: Cow.php
 * Fayl yaratilgan: 02.11.2025 14:39
 * Maqsad:
 */

require_once 'Animal.php';

class Cow extends Animal
{
    public function speak(): void
    {
        echo "$this->name: muuu! \n";
    }
}