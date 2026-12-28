<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q4 - Abstraction
 */

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '22480234', 'Name' => 'Samuel Simpson', 'DCIT 201' => 84.5, 'DCIT 207' => 76.0],
    ['Student ID' => '22480410', 'Name' => 'Ama Mensah', 'DCIT 201' => 91.0, 'DCIT 207' => 88.5],
    ['Student ID' => '22480522', 'Name' => 'Kojo Boateng', 'DCIT 201' => 72.0, 'DCIT 207' => 79.0],
];

$title = 'DCIT 201 Lab Scores';
$date = '2026-12-28';

$csvExporter = new CsvExporter($title, $date);
$mdExporter = new MarkdownExporter($title, $date);

echo "=== CSV EXPORT ===\n";
echo $csvExporter->export($rows) . "\n";

echo "=== MARKDOWN EXPORT ===\n";
echo $mdExporter->export($rows) . "\n";

$csvPath = saveReport($csvExporter, $rows, 'lab-scores');
$mdPath = saveReport($mdExporter, $rows, 'lab-scores');

echo "Saved CSV: {$csvPath}\n";
echo "Saved MD:  {$mdPath}\n";

// Failure case: ReportExporter cannot be instantiated directly
try {
    /** @phpstan-ignore-next-line */
    $exporter = new ReportExporter($title, $date);
    echo "FAIL: ReportExporter should not be instantiable\n";
} catch (Error $e) {
    echo "Caught abstract instantiation error: " . $e->getMessage() . "\n";
}