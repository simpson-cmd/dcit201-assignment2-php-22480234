<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q3 - Polymorphism
 */

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

final class MobileMoney implements PaymentMethod
{
    public function __construct(
        private readonly Network $network,
        private readonly string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $this->phone)) {
            throw new InvalidArgumentException(
                'Mobile money phone number must be 10 digits starting with 0.'
            );
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}