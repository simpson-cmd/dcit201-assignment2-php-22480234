<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q2 - Inheritance
 */

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if (trim($this->name) === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }

        if ($this->price < 0.0 || is_nan($this->price)) {
            throw new InvalidArgumentException('Product price cannot be negative.');
        }

        if (trim($this->sku) === '') {
            throw new InvalidArgumentException('Product SKU cannot be empty.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    final public function getSummary(): string
    {
        $formattedPrice = number_format($this->price, 2, '.', '');
        return "{$this->name} ({$this->sku}) - GHS {$formattedPrice}";
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0.0 || $percent > 100.0 || is_nan($percent)) {
            throw new InvalidArgumentException('Discount percentage must be between 0 and 100.');
        }

        $this->price = round($this->price * (1.0 - ($percent / 100.0)), 2);
    }
}