<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: index.php
 * Fayl yaratilgan: 02.11.2025 14:27
 * Maqsad:
 */

require_once "Dog.php";
require_once "Cat.php";
require_once "Cow.php";

$animals =
    [
        new Dog("Rex"),
        new Cat('Tom'),
        new Cow('Buryonka')
    ];

foreach ($animals as $animal) {
    $animal->speak();
}