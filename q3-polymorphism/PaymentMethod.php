<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 3 (Polymorphism)

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
