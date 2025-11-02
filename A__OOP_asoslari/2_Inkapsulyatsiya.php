<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: 2_Inkapsulyatsiya.php
 * Fayl yaratilgan: 01.11.2025 15:51
 * Maqsad: Ma'lumotlarni himoya qilish
 */

// BankAccount degan class yaratamiz
class BankAccount
{
    private float $balance = 0;  // faqat class ichidan ko'rish mumkin
    public float $balans = 1;
    protected float $balans2 = 2;

//    Pul qo'shish (deposit)
    public function deposit(float $amount): void
    {
//        Agar qo'shilyotgan pul 0 dan katta bo'lsagina balansga qo'shilsin
        if ($amount > 0) {
            $this->balance += $amount;
            echo "Hisobinggizga $amount so'm qo'shildi!" . PHP_EOL;
        } else {
            echo "Musbat son kiriting!" . PHP_EOL;
        }
    }

//    Pul yechish
    public function withDraw(float $amount): void
    {
//        agar balans yechilyotgan puldan katta yoki teng bo'lsa
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
            echo "Balansinggizdan $amount so'm yechildi!" . PHP_EOL;
        } else {
            echo "Balansinggizda yetarli mablag' yo'q ekan" . PHP_EOL;
        }
    }

//    balansni ko'rsatish
    public function getBalance(): void
    {
        echo "Sizning balansinggiz: " . $this->balance . " so'm\n";
    }
}

$acc = new BankAccount();
$acc->deposit(1000);    // 1000 so'm balansga qo'shish
//echo $acc->balance;          // private modifikatorli o'zgaruvchilarga tashqaridan to'g'ridan-to'g'ri murojaat qilib bo'lmaydi
echo $acc->balans . PHP_EOL;   // public ko'rinadi
//echo $acc->balans2 . PHP_EOL;  // protected ko'rinmaydi
$acc->getBalance(); // 1000
$user = new BankAccount();
$user->deposit(10_000);  // pul qo'shish
$user->withDraw(5_000);  // pul yechish, ishlatish
$user->getBalance();

/** Tushuntirish:
 * private - faqat class ichidan ko'rish mumkin,
 * xususiyatlarga tashqaridan to'g'ridan-to'g'ri murojaat qilib bo'lmaydi
 * public - hamma joydan ishlatish mumkin
 * $this->balance shu obyektning ichidagi balans degani
 */

echo "\n######################################################\n\n";

class WaterBottle
{
    private float $water = 0.0;          // boshlang'ich suv balansi 0 litr
    private float $capacity = 10_000.0;  // 10 litr sig'imga ega

//    suv qo'shish
    public function fill(float $ml): void
    {
        $this->water += $ml;    // balans + quyilgan suv
        echo $ml . " millilitr suv qo'shildi!" . PHP_EOL;
    }

//    suv ishlatish
    public function drink(float $ml): void
    {
        if ($ml <= $this->water) {  // agar ishlatilayotgan suv balansdagi suvga teng yoki undan kam bo'lsa ishlatilsin
            $this->water -= $ml;
            echo $ml . " millilitr suv ishlatildi!" . PHP_EOL;
        } else {  // aks holda balansdagi suv yetarli emas
            echo "Suv yetarli emas!\n";
        }
    }

//    suv balansi
    public function check(): void
    {
        echo $this->water . " millilitr suv bor." . PHP_EOL;
    }
}

$suv1 = new WaterBottle();  // yangi obyekt
$suv1->check();             // suv balansi
$suv1->drink(2000);     // 2000 ml suv ishlatish, natija: Suv yetarli emas!
$suv1->fill(5000);      // 5000 ml suv quyish
$suv1->check();            // suv balansi, 5000 ml = 5 litr
$suv1->drink(2000);    // 2 litr suv ishlatildi
$suv1->check();           // suv balansi