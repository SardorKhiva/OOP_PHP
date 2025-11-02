<?php
/**
 * Foydalanuvchi: User
 * Loyiha nomi: oop_php
 * Fayl nomi: Cart.php
 * Fayl yaratilgan: 01.11.2025 18:08
 * Maqsad:
 */

//require_once "Product.php";
require_once "product.php";

class Cart
{
    private array $items = [];

    public function addProduct(Product $product, $quantity = 1): void
    {
        $this->items[] =
            [
                'product' => $product,
                'quantity' => $quantity
            ];
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item['product']->getPrice() * $item['quantity'];
        }
        return $total;
    }

    public function showCart(): void
    {
        foreach ($this->items as $item) {
            echo $item['product']->getName() . ' x ' . $item['quantity'] . "<br>" . PHP_EOL;
        }
        echo "<br>Jami:</b> " . $this->getTotal() . " so'm";
    }
}