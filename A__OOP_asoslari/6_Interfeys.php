<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: 6_Interfeys.php
 * Fayl yaratilgan: 01.11.2025 17:30
 * Maqsad: Sinflar o'zaro 1 xil "shartnoma" asosida ishlashi
 */

interface PaymentMethod
{
    public function pay($amount);
}

class Payme implements PaymentMethod
{
    public function pay($amount): string
    {
        return "Payme orqali $amount so'm to'landi.";
    }
}

class Click implements PaymentMethod
{
    public function pay($amount): string
    {
        return "Click orqali $amount so'm to'landi.";
    }
}

class OSMPTerminal implements PaymentMethod
{
    public function pay($amount): string
    {
        return "OSMP Terminal orqali $amount so'm to'landi.";
    }
}

function processPayment(PaymentMethod $method, $amount): void
{
    echo $method->pay($amount) . PHP_EOL;
}

processpayment(new Payme(), 15_000);         // Payme orqali 15000 so'm to'landi.
processPayment(new Click(), 20_000);         // Click orqali 20000 so'm to'landi.
processpayment(new OSMPTerminal(), 25_000);  // OSMP Terminal orqali 25000 so'm to'landi.

