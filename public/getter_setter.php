<?php

/*
class Person
{
    private string $name = 'Bob';
    public int $age = 20;

    // setter metodlari
    public function setName($name)
    {
        $this->name = $name;
    }

    public function setAge($age)
    {
        $this->age = $age;
    }

    // getter metodlari
    public function getName()
    {
        return $this->name;
    }

    public function getAge()
    {
        return $this->age;
    }
}

$person = new Person(); // constructor bo'lmagani uchun xatolik beradi
$person2 = new Person();
$person3 = new Person();

// bu obyekt uchun name va age xususiyatlari standart qiymatga ega
// echo $person->name . PHP_EOL; // Bob, name private bo'lgani uchun xatolik beradi
echo $person->age . PHP_EOL;

// setter metodlari orqali qiymatlarni o'zgartirish
$person2->setName('Alisa'); // 
$person2->setAge(28);
// echo $person2->name . PHP_EOL; // Alisa, name private bo'lgani uchun xatolik beradi
echo $person2->getName() . PHP_EOL; // Alisa, getter metodi orqali private ni olish mumkin 
echo $person2->age . PHP_EOL; // 28

// bu obyekt uchun name va age xususiyatlari standart qiymatga ega
// getter metodlari orqali qiymatlarni olish
// echo $person3->name . PHP_EOL; // Bob // private bo'lgani uchun xatolik beradi
echo $person3->age . PHP_EOL;
echo $person3->getName() . PHP_EOL; // Bob 
echo $person3->getAge() . PHP_EOL; // 20

*/

class Person
{
    private int $age;

    public function __construct(int $age)
    {
        $this->setAge($age); // constructor ichida setter metodini chaqirish va tekshirish
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function setAge(int $age): void
    {
        if ($age >= 0 && $age <= 120) {
            $this->age = $age;
        } else {
            throw new InvalidArgumentException("Yosh 0 dan 120 gacha bo'lishi kerak");
        }
    }
}

$p = new Person(25); // age = 25
echo $p->getAge() . PHP_EOL; // 25

$p->setAge(15); // yoshni 15 ga o'zgartirish
// $p->setAge(-5);   // yoshni -5 ga o'zgartirish, xatolik beradi
echo $p->getAge() . PHP_EOL; // xatolik beradi, yosh noto'g'ri