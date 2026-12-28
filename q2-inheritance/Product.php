<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 2 (Inheritance)

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    // final: no subclass can change how the stock code is reported.
    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if (!($percent >= 0 && $percent <= 100)) {
            throw new InvalidArgumentException('Discount must be from 0 to 100 percent');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
