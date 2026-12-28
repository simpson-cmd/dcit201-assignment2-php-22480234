<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q4 - Abstraction
 */

require_once __DIR__ . '/Exportable.php';

/** @param list<array<string, scalar|null>> $rows */
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $safeBasename = basename($basename);
    if ($safeBasename === '' || $safeBasename === '.' || $safeBasename === '..') {
        throw new InvalidArgumentException('Invalid report basename.');
    }

    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir) && !mkdir($outputDir, 0775, true) && !is_dir($outputDir)) {
        throw new RuntimeException("Failed to create output directory: {$outputDir}");
    }

    $extension = ltrim($e->getFileExtension(), '.');
    $filePath = $outputDir . DIRECTORY_SEPARATOR . "{$safeBasename}.{$extension}";
    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Failed to write report to: {$filePath}");
    }

    return "q4-abstraction/output/{$safeBasename}.{$extension}";
}