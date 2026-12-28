<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q4 - Abstraction
 */

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected readonly string $title,
        protected readonly string $date
    ) {
        if (trim($this->title) === '') {
            throw new InvalidArgumentException('Report title cannot be empty.');
        }

        if (trim($this->date) === '') {
            throw new InvalidArgumentException('Report date cannot be empty.');
        }
    }

    /**
     * Template method: fixes the export pipeline (header -> rows -> footer)
     * while delegating formatting details to subclasses.
     *
     * @param list<array<string, scalar|null>> $rows
     */
    final public function export(array $rows): string
    {
        if ($rows === []) {
            $lines = [$this->formatHeader([]), $this->formatFooter(0)];
            return implode("\n", $lines) . "\n";
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }

    /** @param list<string|int> $columns */
    abstract protected function formatHeader(array $columns): string;

    /** @param array<string, scalar|null> $row */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        $timestamp = $this->stamp($this->date);
        return "Total records: {$count} | {$timestamp}";
    }
}