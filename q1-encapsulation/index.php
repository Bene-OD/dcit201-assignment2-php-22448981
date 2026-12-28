<?php
declare(strict_types=1);

// Bene Oduro, 22448981, Question 1

class StudentRecord
{
    private string $name;
    private array $scores = [];

    public function __construct(public readonly string $studentId)
    {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name ?? '';
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)
            || $score < 0 || $score > 100
            || array_key_exists($courseCode, $this->scores)) {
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
        if ($this->scores === []) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->scores[$courseCode] ?? null;
        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80 && $score <= 100 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}

$record = new StudentRecord('22448981');
$record->setName('Bene Oduro');

echo "Student: {$record->getName()} ({$record->studentId})\n";
echo 'DCIT 201: ' . ($record->addScore('DCIT 201', 82.5) ? 'added' : 'rejected') . "\n";
echo 'MATH 121: ' . ($record->addScore('MATH 121', 76.0) ? 'added' : 'rejected') . "\n";
echo 'STAT 112: ' . ($record->addScore('STAT 112', 68.0) ? 'added' : 'rejected') . "\n";
echo 'Score above 100: ' . ($record->addScore('PHYS 101', 101.0) ? 'added' : 'rejected') . "\n";
echo 'Duplicate DCIT 201: ' . ($record->addScore('DCIT 201', 90.0) ? 'added' : 'rejected') . "\n";
echo 'Bad course code: ' . ($record->addScore('dcit 201', 70.0) ? 'added' : 'rejected') . "\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 grade: {$record->getGrade('DCIT 201')}\n";
echo "MATH 121 grade: {$record->getGrade('MATH 121')}\n";
echo "STAT 112 grade: {$record->getGrade('STAT 112')}\n";
echo "Unknown course grade: {$record->getGrade('ENGL 101')}\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo "Empty name rejected: {$error->getMessage()}\n";
}

try {
    echo $record->scores;
} catch (Error $error) {
    echo "Private scores access rejected: {$error->getMessage()}\n";
}

try {
    $record->studentId = '12345678';
} catch (Error $error) {
    echo "Student ID change rejected: {$error->getMessage()}\n";
}
