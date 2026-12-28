<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q4 - Abstraction
 */

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}