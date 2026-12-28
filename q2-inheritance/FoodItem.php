<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q2 - Inheritance
 */

require_once __DIR__ . '/Product.php';

final class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        $parsed = DateTimeImmutable::createFromFormat('Y-m-d', $expiryDate);
        if ($parsed === false || $parsed->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
        }

        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTimeImmutable::createFromFormat('Y-m-d', $today);
        if ($todayDate === false || $todayDate->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException('Reference date must be in Y-m-d format.');
        }

        return $this->expiryDate < $todayDate->format('Y-m-d');
    }

    public function getFoodSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}