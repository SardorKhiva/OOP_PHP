<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: Product.php
 * Fayl yaratilgan: 01.11.2025 18:02
 * Maqsad: Mahsulotlar classi
 */

class Product
{

    private int $id;
    private string $name;
    private float $price;

    public function __construct(int $id, string $name, float $price)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }
}

