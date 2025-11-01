<?php
// public - hamma joydan chaqirilishi mumkin/kerak 
/*
class PublicUser
{
    public $name = 'Sardor';
}

$u = new PublicUser();
echo $u->name . PHP_EOL; // tashqaridan chaqirish mumkin
*/

// protected - faqat class ichida va 
// undan meros olgan classlarda chaqirilishi mumkin
/*
class ProtectedUser
{
    protected $password = "12345";
}

class Admin extends ProtectedUser
{
    public function showPassword()
    {
        return $this->password; // meros olgan class ichida chaqirish mumkin
    }
}

$a = new Admin();
echo '$a showPassword metodi: ' . $a->showPassword() . PHP_EOL; // meros olgan class ichida chaqirish mumkin
// echo $a->password; // xatolik beradi, chunki protected tashqaridan chaqirish mumkin emas
*/

// private - faqat class ichida chaqirilishi mumkin
/*
class PrivateUser
{
    private $secret = 'Top Secret';

    public function getSecret()
    {
        return $this->secret; // class ichida chaqirish mumkin
    }
}

class PrivateAdmin extends PrivateUser
{
    public function test()
    {
        return $this->secret; // xatolik beradi, chunki private meros olgan classlarda chaqirish mumkin emas, meros olgan class private xususiyatlariga kira olmaydi(ko'rmaydi)
    }
}

$u = new PrivateAdmin();
echo $u->getSecret() . PHP_EOL; // class ichida chaqirish mumkin
// echo $u->secret; // xatolik beradi, chunki private tashqaridan chaqirish mumkin emas
// echo $u->test(); // xatolik beradi, chunki private meros olgan classlarda chaqirish mumkin emas!
*/

class User
{
    public $name = "Sardor"; // public, hammaga ko'rinadi
    protected $email = "test@mail.uz"; // protected, faqat class ichida va undan meros olgan classlarda ko'rinadi
    private $password = "12345"; // private, faqat class ichida ko'rinadi

    public function getPassword()
    {
        return $this->password; //metod orqali private dan foydalanishga imkon, class ichida chaqirish mumkin
    }
}

class Admin extends User
{
    public function showInfo()
    {
        echo $this->name; // public, class ichida chaqirish mumkin
        echo $this->email; // protected, meros olgan class ichida chaqirish mumkin
        echo $this->password; // private - mumkin emas, meros olgan class private xususiyatlariga kira olmaydi(ko'rmaydi)
    }
}

$user = new User();
echo $user->name . PHP_EOL; // public, tashqaridan chaqirish mumkin
// echo $user->email . PHP_EOL; // protected - mumkin emas, tashqaridan chaqirish mumkin emas
// echo $user->password . PHP_EOL; // private - mumkin emas, tashqaridan chaqirish mumkin emas
echo $user->getPassword() . PHP_EOL; // private ga metod orqali murojaat qilish mumkin, class ichida chaqirish mumkin