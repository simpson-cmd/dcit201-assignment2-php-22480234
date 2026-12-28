<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q4 - Abstraction
 */

require_once __DIR__ . '/ReportExporter.php';

final class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->toCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsvLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        $timestamp = $this->stamp($this->date);
        return "Total records: {$count},{$timestamp}";
    }

    /** @param list<scalar|null> $fields */
    private function toCsvLine(array $fields): string
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new RuntimeException('Unable to open temporary stream for CSV export.');
        }

        $stringFields = array_map(
            static fn(mixed $v): string => $v === null ? '' : (string) $v,
            $fields
        );
        fputcsv($stream, $stringFields, ',', '"', '\\');
        rewind($stream);
        $line = (string) stream_get_contents($stream);
        fclose($stream);

        return rtrim($line, "\r\n");
    }
}