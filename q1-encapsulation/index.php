<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q1 - Encapsulation
 */

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22480234', '  Samuel Nana Kweku Simpson Jr.  ');
echo "Student: {$record->getName()} (ID: {$record->studentId})\n";
echo "Initial average (no scores): " . $record->getAverage() . "\n";

// Valid scores
echo "Add DCIT 201 (84.5): " . ($record->addScore('DCIT 201', 84.5) ? 'PASS' : 'FAIL') . "\n";
echo "Add DCIT 207 (76.0): " . ($record->addScore('DCIT 207', 76.0) ? 'PASS' : 'FAIL') . "\n";
echo "Add DCIT 211 (62.0): " . ($record->addScore('DCIT 211', 62.0) ? 'PASS' : 'FAIL') . "\n";

// Invalid score additions (should return false)
echo "Add score > 100 (105.0): " . ($record->addScore('CBAS 210', 105.0) ? 'PASS' : 'FAIL (rejected)') . "\n";
echo "Add duplicate DCIT 201: " . ($record->addScore('DCIT 201', 90.0) ? 'PASS' : 'FAIL (rejected)') . "\n";
echo "Add bad format 'dcit201': " . ($record->addScore('dcit201', 80.0) ? 'PASS' : 'FAIL (rejected)') . "\n";

// Counts, average, and grades
echo "Courses recorded: " . $record->getCourseCount() . "\n";
echo "DCIT 201 score/grade: " . $record->getScore('DCIT 201') . " (" . $record->getGrade('DCIT 201') . ")\n";
echo "DCIT 207 score/grade: " . $record->getScore('DCIT 207') . " (" . $record->getGrade('DCIT 207') . ")\n";
echo "DCIT 211 score/grade: " . $record->getScore('DCIT 211') . " (" . $record->getGrade('DCIT 211') . ")\n";
echo "Missing course CHEM 217 grade: " . $record->getGrade('CHEM 217') . "\n";
echo "Average: " . $record->getAverage() . "\n";

// Failure case 1: empty name
try {
    $record->setName('   ');
    echo "FAIL: empty name was accepted\n";
} catch (InvalidArgumentException $e) {
    echo "Caught empty name: " . $e->getMessage() . "\n";
}

// Failure case 2: external access to private $scores
try {
    /** @phpstan-ignore-next-line */
    $scores = $record->scores;
    echo "FAIL: \$scores was accessible\n";
} catch (Error $e) {
    echo "Caught private \$scores access: " . $e->getMessage() . "\n";
}

// Failure case 3: reassigning public readonly $studentId
try {
    /** @phpstan-ignore-next-line */
    $record->studentId = '99999999';
    echo "FAIL: \$studentId was modified\n";
} catch (Error $e) {
    echo "Caught readonly \$studentId mutation: " . $e->getMessage() . "\n";
}