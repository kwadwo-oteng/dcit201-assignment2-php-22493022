<?php

declare(strict_types=1);

// Name: Kwadwo Akore Oteng
// Student ID: 22493022
// Question 2: Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCT SYSTEM\n";
echo "==========================\n\n";

$today = date('Y-m-d');

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2024-12-31"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2030-06-30"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL-001",
    24
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Smartphone",
    3200.00,
    "SP-001",
    12,
    256
);

// Display product summaries
echo "PRODUCT SUMMARIES\n";
echo "-----------------\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check food expiry
echo "\nEXPIRY CHECK\n";
echo "------------\n";

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk Powder expired: ";
var_dump($food2->isExpired($today));

// Apply discount to smartphone
echo "\nSMARTPHONE DISCOUNT\n";
echo "-------------------\n";

echo "Before discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "After 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo "Updated summary:\n";
echo $phone->getSummary() . "\n";

// Demonstrate inheritance
echo "\nINHERITANCE TEST\n";
echo "----------------\n";

echo "Is smartphone a Product? ";

var_dump($phone instanceof Product);

echo "Is smartphone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "SmartPhone direct parent class: "
    . get_parent_class($phone) . "\n";

echo "Is SmartPhone a subclass of Product? ";

var_dump(is_subclass_of($phone, Product::class));

echo "\nEND OF TEST\n";
