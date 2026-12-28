<?php
declare(strict_types=1);

/**
 * Author: Samuel Nana Kweku Simpson Jr.
 * Student ID: 22480234
 * Question: Q1 - Encapsulation
 */

final class StudentRecord
{
    /** @var array<string, float> */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $this->studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($this->name);
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Student name cannot be empty.');
        }

        $this->name = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0.0 || $score > 100.0 || is_nan($score)) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $count = count($this->scores);
        if ($count === 0) {
            return 0;
        }

        return round(array_sum($this->scores) / $count, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }

        $bucket = (int) floor($this->scores[$courseCode]);

        return match (true) {
            $bucket >= 80 && $bucket <= 100 => 'A',
            $bucket >= 75 && $bucket <= 79  => 'B+',
            $bucket >= 70 && $bucket <= 74  => 'B',
            $bucket >= 65 && $bucket <= 69  => 'C+',
            $bucket >= 60 && $bucket <= 64  => 'C',
            $bucket >= 55 && $bucket <= 59  => 'D+',
            $bucket >= 50 && $bucket <= 54  => 'D',
            $bucket >= 45 && $bucket <= 49  => 'E',
            default                         => 'F',
        };
    }
}