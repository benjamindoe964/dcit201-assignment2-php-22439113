<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 2 (Inheritance)

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->checkDate($expiryDate);
        $this->expiryDate = $expiryDate;
    }

    // Y-m-d dates sort correctly as text, so they can be compared with >.
    // The item can still be sold on the expiry date itself.
    public function isExpired(string $today): bool
    {
        $this->checkDate($today);
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }

    // PHP turns 2026-02-30 into 2026-03-02, so format the date again and compare.
    private function checkDate(string $date): void
    {
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("Not a valid Y-m-d date: {$date}");
        }
    }
}
