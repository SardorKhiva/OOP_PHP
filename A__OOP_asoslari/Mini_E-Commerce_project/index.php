<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: index.php
 * Fayl yaratilgan: 01.11.2025 19:13
 * Maqsad: OOP ni amalda ishlatish
 */

// Biz Mini E-Commerce (kichik do'kon) tizimi yasaymiz.
require_once "Cart.php";

$p1 = new Product(1, 'Non', 3000);
$p2 = new Product(2, 'Sut', 8000);

$cart = new Cart();
$cart->addProduct($p1, 2);
$cart->addProduct($p2, 1);

$cart->showCart();
