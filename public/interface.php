<?php
// interface - faqat metod deklaratsiyalarini o'z ichiga olishi mumkin bo'lgan classga o'xshash tuzilma
interface AnimalsInterface
{

    public function makeSound(); // interface ichidagi metodlarning deklaratsiyasi (body - tanasi yo'q)
}

// class makeSound metodini o'z ichiga olishi shart
class Dog implements AnimalsInterface  // implements - interface ni amalga oshirish uchun ishlatiladi
{
    public function makeSound()
    {
        echo "Vov-vov\n";
    }
}

class Cat implements AnimalsInterface
{
    public function makeSound()
    {
        echo "Miyov-miyov\n";
    }
}

// foydalanish
$dog = new Dog();
$cat = new Cat();

$dog->makeSound(); // Vov-vov
$cat->makeSound(); // Miyov-miyov