<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q4 - Abstraction
 */

interface Exportable
{
    /** @param list<array<string, scalar|null>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}