<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q2 - Inheritance
 */

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        if ($this->warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }

        parent::__construct($name, $price, $sku);
    }

    public function getWarrantyMonths(): int
    {
        return $this->warrantyMonths;
    }

    public function getElectronicSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}