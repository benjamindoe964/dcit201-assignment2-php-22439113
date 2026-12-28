<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 3 (Polymorphism)

require_once __DIR__ . '/PaymentMethod.php';

// Works for any PaymentMethod and never checks which class it was given.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return sprintf(
        'Amount: GHS %.2f | %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}
