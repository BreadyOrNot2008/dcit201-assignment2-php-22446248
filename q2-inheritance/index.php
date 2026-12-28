<?php
declare(strict_types=1);

// Name: Brendan Agyeman Dapaah | Student ID: 22446248 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2025-01-01');
$milk = new FoodItem('Fresh Milk', 25.0, 'FD-002', '2027-06-01');
$lamp = new ElectronicItem('Desk Lamp', 180.0, 'EL-010', 12);
$phone = new SmartPhone('Galaxy A17', 2400.0, 'SP-101', 24, 256);

echo $rice->getFoodSummary() . ' | Expired today? ' . ($rice->isExpired('2026-12-28') ? 'yes' : 'no') . PHP_EOL;
echo $milk->getFoodSummary() . ' | Expired today? ' . ($milk->isExpired('2026-12-28') ? 'yes' : 'no') . PHP_EOL;
echo $lamp->getElectronicSummary() . PHP_EOL;
echo $phone->getSmartPhoneSummary() . PHP_EOL;

$phone->applyDiscount(10.0);
echo 'After 10% discount: ' . $phone->getSmartPhoneSummary() . PHP_EOL;

var_dump($phone instanceof Product);
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;