<?php
// trait - qayta ishlatilishi mumkin bo'lgan kod bloklarini yaratish uchun ishlatiladi
// traitlar classga o'xshaydi, lekin ular to'liq class emas
// traitlar bir nechta classlarda kodni qayta ishlatish uchun ishlatiladi
// trait ichida metodlar va xususiyatlar bo'lishi mumkin
// traitlar "use" kalit so'zi yordamida classlarda ishlatiladi

/*
trait Logger
{
    public function log(string $message): void
    {
        echo "Log: $message\n";
    }
}

class User1
{
    use Logger; // Logger traitini User classida ishlatish
}

class Order
{
    use Logger; // Logger traitini Order classida ishlatish
}

$user = new User1();
$user->log("Foydalanuvchi yaratildi."); // Log: Foydalanuvchi yaratildi.

$order = new Order();
$order->log('Yangi buyurtma qabul qilindi.'); // Log: Yangi buyurtma qabul qilindi. 
*/

// metodlar conflict bo'lsa nima qilish kerak?
trait A
{
    public function say()
    {
        echo "From A\n";
    }
}

trait B
{
    public function say()
    {
        echo "From B\n";
    }
}

class Example
{
    use A, B{
        B::say insteadof A; // B ning say metodini ishlat, A ni emas
        A::say as sayFromA; // A ning say metodini sayFromA nomi bilan ishlatish mumkin
    }
}

$e = new Example();
$e->say();        // From B
$e->sayFromA();  // From A