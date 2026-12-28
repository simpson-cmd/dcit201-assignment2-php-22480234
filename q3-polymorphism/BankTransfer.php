<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q3 - Polymorphism
 */

require_once __DIR__ . '/PaymentMethod.php';

final class BankTransfer implements PaymentMethod
{
    public function __construct(
        private readonly string $bankName
    ) {
        if (trim($this->bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}