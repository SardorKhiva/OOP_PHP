<?php

// Abstract class - faqat voris olish uchun mo'ljallangan class
abstract class Animal
{
    // Abstract method - faqat abstract class ichida bo'lishi mumkin va faqat voris classlarda amalga oshirilishi kerak
    // Abstract method (does not have a body)
    // har obyektda turlicha bo'lishi kerak bo'lgan metodlar uchun ishlatiladi
    abstract public function makeSound();

    // Oddiy metod
    // hamma voris classlarda mavjud bo'ladi
    public function sleep()
    {
        echo "Xrrr...\n";
    }
}

class Dog extends Animal
{
    public function makeSound()
    {
        echo "Vov-vov\n";
    }
}

class Cat extends Animal
{
    public function makeSound()
    {
        echo "Miyov-miyov\n";
    }
}

echo "\t Dog:\n";
$dog = new Dog();
$dog->makeSound(); // Vov-vov
$dog->sleep();     // Xrrr...

echo "\n\t Cat:\n";
$cat = new Cat();
$cat->makeSound(); // Miyov-miyov
$cat->sleep();     // Xrrr...

echo "\n\t-----------------------\n\n";
abstract class Robot
{
    abstract public function start();
    abstract public function stop();

    public function charge()
    {
        echo "Robot zaryad olmoqda...\n";
    }
}
// $robot = new Robot(); // xatolik beradi, abstract classdan obyekt olish mumkin emas

class Terminator extends Robot
{
    public function start()
    {
        echo "Terminator ishga tushdi...\n";
    }

    public function stop()
    {
        echo "Terminator to'xtadi...\n";
    }
}

$T800 = new Terminator();
$T800->start(); // Terminator ishga tushdi
$T800->charge(); // Robot zaryad olmoqda...
$T800->stop();  // Terminator to'xtadi