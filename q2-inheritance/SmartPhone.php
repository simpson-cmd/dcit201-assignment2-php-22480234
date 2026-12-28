<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q2 - Inheritance
 */

require_once __DIR__ . '/ElectronicItem.php';

final class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        if ($this->storageGb <= 0) {
            throw new InvalidArgumentException('Storage size must be greater than 0 GB.');
        }

        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getStorageGb(): int
    {
        return $this->storageGb;
    }

    public function getSmartPhoneSummary(): string
    {
        return $this->getElectronicSummary() . " | Storage: {$this->storageGb}GB";
    }
}