<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q3 - Polymorphism
 */

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

/** @var list<PaymentMethod> $methods */
$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4532 0199 8844 7712'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "Total of all fees: GHS " . number_format($totalFees, 2, '.', '') . "\n";

// Failure case: invalid mobile money number
try {
    new MobileMoney(Network::Telecel, '233201234567');
    echo "FAIL: invalid phone number was accepted\n";
} catch (InvalidArgumentException $e) {
    echo "Caught invalid mobile money number: " . $e->getMessage() . "\n";
}