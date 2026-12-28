<?php
declare(strict_types=1);

// Name: Theophilus Yalley
// Student ID: 22451820
// Question: 2 - Inheritance

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "CAMPUS SHOP PRODUCTS\n";
echo "====================\n\n";

// Create two food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2025-01-01");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2099-12-31");

// Create an electronic item
$laptop = new ElectronicItem("HP Laptop", 4500.00, "EL-001", 12);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 3500.00, "SP-001", 24, 256);

// Display summaries
echo "PRODUCT SUMMARIES\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Check expiry dates
echo "EXPIRY CHECKS\n";
$today = date('Y-m-d');

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk Powder expired: ";
var_dump($food2->isExpired($today));

// Apply discount
echo "\nSMARTPHONE AFTER 10% DISCOUNT\n";
$phone->applyDiscount(10.0);
echo $phone->getSummary() . "\n\n";

// Test inheritance
echo "INHERITANCE TESTS\n";
echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "SmartPhone's direct parent: ";
echo get_parent_class($phone) . "\n";