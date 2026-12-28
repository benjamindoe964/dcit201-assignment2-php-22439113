<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 3 (Polymorphism)

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('0000111122223456'), // a made-up number
    new CashPayment(),
    new BankTransfer('Campus Bank'),
];

echo "--- Checkout ---\n";
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}
printf("Total fees: GHS %.2f\n", $totalFees);

echo "--- Networks ---\n";
foreach (Network::cases() as $network) {
    echo (new MobileMoney($network, '0201234567'))->getName() . "\n";
}

echo "--- Invalid mobile money numbers ---\n";
foreach (['024123456', '02412345678', '1241234567', '02412E4567'] as $phone) {
    try {
        new MobileMoney(Network::Telecel, $phone);
        echo "WRONG: {$phone} was accepted\n";
    } catch (InvalidArgumentException $e) {
        echo "{$phone} caught: {$e->getMessage()}\n";
    }
}
