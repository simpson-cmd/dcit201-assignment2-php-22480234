<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q4 - Abstraction
 */

require_once __DIR__ . '/ReportExporter.php';

final class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        if ($columns === []) {
            return "# {$this->title}\n\nNo records.";
        }

        $headerRow = '| ' . implode(' | ', array_map('strval', $columns)) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return "# {$this->title}\n\n{$headerRow}\n{$separator}";
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            static fn(mixed $v): string => str_replace('|', '\\|', (string) ($v ?? '')),
            array_values($row)
        );

        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        $timestamp = $this->stamp($this->date);
        return "\n*Records: {$count} — {$timestamp}*";
    }
}