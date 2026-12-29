<?php
declare(strict_types=1);

// Name: Abraham Ashitei | Student ID: 22476866 | Question 2
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-10-01');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2027-04-15');
$laptop = new ElectronicItem('Campus Laptop', 4500.00, 'EL-010', 24);
$phone = new SmartPhone('Student Smartphone', 3200.00, 'EL-021', 12, 256);

foreach ([$rice, $milk, $laptop, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo 'Rice expired on 2026-12-28: ' . ($rice->isExpired('2026-12-28') ? 'Yes' : 'No') . PHP_EOL;
echo 'Milk expired on 2026-12-28: ' . ($milk->isExpired('2026-12-28') ? 'Yes' : 'No') . PHP_EOL;

$phone->applyDiscount(10.0);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'SmartPhone parent class: ' . get_parent_class($phone) . PHP_EOL;
