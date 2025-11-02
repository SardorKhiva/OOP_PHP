<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: 4_Polimorfizm.php
 * Fayl yaratilgan: 01.11.2025 17:09
 * Maqsad: Truli obyektlar bitta metod nomidan turlicha foydalanishi
 * Izoh: Polimorfizm metodni turlicha amalga oshirish imkonini beradi
 *              Tushuncha:
 * 'Poli' - ko'p, 'morf' - shakl.
 * Ya'ni, bir xil metod, lekin har xil xatti-harakat.
 */

class Bird
{
    public function sound(): void
    {
        echo "Chir-chir\n";
    }
}

class Duck extends Bird
{
    public function sound(): void
    {
        echo "Qaq-qaq\n";
    }
}

class Crow extends Bird
{
    public function sound(): void
    {
        echo "Qarr-qarr\n";
    }
}

// hammasini bir xil funksiyada chaqiramiz
function makeSound(Bird $bird): void
{
    $bird->sound();
}

makeSound(new Bird());
makeSound(new Duck());
makeSound(new Crow());

/**
 * Bird $bird  -  bu funksiya faqat Bird yoki uning farzandlarini qabul qiladi
 * sound()  -  har bir classda turlicha ishlaydi
 * function makeSound()  -  bir xil funksiya, lekin har xil natija
 */

echo "\n######################################################\n\n";


// Shape - ota class
class Shape
{
    public function draw(): void
    {
        echo "Geometrik shakl chizilgan\n";
    }
}

class Circle extends Shape
{
    public function draw(): void
    {
        echo "doira shakli chizilgan\n";
    }
}

class Square extends Shape
{
    public function draw(): void
    {
        echo "kvadrat shakli chizilgan\n";
    }
}

function makeShape(Shape $shape): void
{
    $shape->draw();
}

makeSHape(new Shape());
makeShape(new Circle());
makeShape(new Square());
