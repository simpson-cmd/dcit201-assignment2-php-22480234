<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q2 - Inheritance
 */

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2026-08-15');
$freshFood = new FoodItem('Indomie Carton', 185.00, 'FD-002', '2027-06-30');
$electronics = new ElectronicItem('Desk Fan', 450.00, 'EL-101', 12);
$phone = new SmartPhone('iPhone 14 Pro Max', 8500.00, 'SP-901', 24, 256);

echo $expiredFood->getFoodSummary() . "\n";
echo $freshFood->getFoodSummary() . "\n";
echo $electronics->getElectronicSummary() . "\n";
echo $phone->getSmartPhoneSummary() . "\n\n";

echo "Expired food isExpired ({$today}): " . ($expiredFood->isExpired($today) ? 'true' : 'false') . "\n";
echo "Fresh food isExpired ({$today}): " . ($freshFood->isExpired($today) ? 'true' : 'false') . "\n\n";

$phone->applyDiscount(10.0);
echo "After 10% discount:\n";
echo $phone->getSmartPhoneSummary() . "\n\n";

echo "phone instanceof SmartPhone: " . ($phone instanceof SmartPhone ? 'yes' : 'no') . "\n";
echo "phone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? 'yes' : 'no') . "\n";
echo "phone instanceof Product: " . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo "get_parent_class(phone): " . get_parent_class($phone) . "\n";
echo "get_parent_class(ElectronicItem): " . get_parent_class(ElectronicItem::class) . "\n";
echo "get_parent_class(FoodItem): " . get_parent_class(FoodItem::class) . "\n";