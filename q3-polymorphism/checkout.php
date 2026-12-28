<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q3 - Polymorphism
 */

require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    if ($amount < 0.0 || is_nan($amount)) {
        throw new InvalidArgumentException('Amount cannot be negative.');
    }

    $fee = $method->getFee($amount);
    $total = round($amount + $fee, 2);

    $amountFmt = number_format($amount, 2, '.', '');
    $feeFmt = number_format($fee, 2, '.', '');
    $totalFmt = number_format($total, 2, '.', '');

    return "{$method->getName()} | Amount: GHS {$amountFmt} | Fee: GHS {$feeFmt} | Total: GHS {$totalFmt}";
}