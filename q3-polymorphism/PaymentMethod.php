<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q3 - Polymorphism
 */

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}