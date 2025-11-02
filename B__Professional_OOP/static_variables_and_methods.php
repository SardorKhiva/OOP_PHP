<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: static_variables_and_methods.php
 * Fayl yaratilgan: 02.11.2025 19:18
 * Maqsad: statik o'zgaruvchi va metodlar
 * Tushuncha: Static - bu 'barcha uchun umumiy' degani.
 *  Uni obyekt yaratmasdan chaqirish mumkin.
 */

class Counter
{
    public static int $count = 0;

    public function __construct()
    {
        self:: $count++;
    }

    public static function showCount(): void
    {
        echo "Hozircha " . self:: $count . " ta obyekt bor.\n";
    }
}

$a = new Counter();
$b = new Counter();
$c = new Counter();

Counter:: showCount();  // Hozircha 3 ta obyekt bor.

/**
 * static   -   umumiy o'zgaruvchi yoki metod
 * self::   -   static elementni chaqirish
 * ::       -   '2 ta 2 nuqta' static ga kirish belgisi
 */
// AMALIY TOPSHIRIQ

class Foydalanuvchi
{
    public static int $adadi = 0;

    public function __construct()       // har yangi obyekt hosil qilinganda sanab borsin
    {
        self:: $adadi++;
    }

    public static function adadChiqarish(): void
    {
        echo "Hozirda " . self:: $adadi . " ta foydalanuvchi bor.\n";
    }
}

// bo'sh obyektlar hosil qilish
$a = new Foydalanuvchi();
$b = new Foydalanuvchi();
$c = new Foydalanuvchi();

// class ichidagi metodga obyekt hosil qilmasdan murojaat qilish
Foydalanuvchi:: adadChiqarish();
/*
$temp = [];
for ($i = 'a'; $i <= 'z'; $i++)
{
    $temp[$i] = new Foydalanuvchi();
}

Foydalanuvchi::adadChiqarish();

$j = 0;
for ($i = 'a'; $i <= 'z'; $i++, $j++)
{
    echo "$j: ";
    echo $i . PHP_EOL;
}
echo $j . PHP_EOL;
*/