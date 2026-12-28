<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 2 (Inheritance)

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

// A fixed date, so the output is the same every time the program runs.
$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-31');
$milk = new FoodItem('Fresh Milk 1L', 28.50, 'FD-002', '2026-12-20');
$kettle = new ElectronicItem('Electric Kettle', 250.00, 'EL-001', 12);
$phone = new SmartPhone('Volta X1', 3200.00, 'EL-002', 24, 128);

echo "--- Summaries ---\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "--- Expiry check on {$today} ---\n";
echo 'Rice expired: ' . ($rice->isExpired($today) ? 'Yes' : 'No') . "\n";
echo 'Milk expired: ' . ($milk->isExpired($today) ? 'Yes' : 'No') . "\n";
echo 'Milk expired on its expiry date: ' . ($milk->isExpired('2026-12-20') ? 'Yes' : 'No') . "\n";

echo "--- 10% discount on the phone ---\n";
printf("Before: GHS %.2f\n", $phone->getPrice());
$phone->applyDiscount(10);
printf("After: GHS %.2f\n", $phone->getPrice());
echo $phone->getSummary() . "\n";
echo "SKU from the inherited getSku(): {$phone->getSku()}\n";

echo "--- A SmartPhone is a Product ---\n";
echo 'instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'Yes' : 'No') . "\n";
echo 'instanceof Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
echo 'instanceof FoodItem: ' . ($phone instanceof FoodItem ? 'Yes' : 'No') . "\n";
$parent = get_parent_class($phone);
$grandparent = get_parent_class($parent);
echo "SmartPhone -> {$parent} -> {$grandparent}\n";

echo "--- Rejected values ---\n";
foreach ([-5, 120] as $percent) {
    try {
        $phone->applyDiscount($percent);
        echo "WRONG: discount {$percent} was accepted\n";
    } catch (InvalidArgumentException $e) {
        echo "Discount {$percent} caught: {$e->getMessage()}\n";
    }
}
foreach (['31-12-2026', '2026-02-30'] as $date) {
    try {
        new FoodItem('Bread', 20.00, 'FD-003', $date);
        echo "WRONG: date {$date} was accepted\n";
    } catch (InvalidArgumentException $e) {
        echo "Date caught: {$e->getMessage()}\n";
    }
}
