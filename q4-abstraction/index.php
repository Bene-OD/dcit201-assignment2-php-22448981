<?php
declare(strict_types=1);

// Bene Oduro, 22448981, Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract public function formatHeader(array $columns): string;
    abstract public function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return "Records: {$count} | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}

class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return implode(',', array_map([$this, 'csvValue'], $columns));
    }

    public function formatRow(array $row): string
    {
        return implode(',', array_map([$this, 'csvValue'], array_values($row)));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function csvValue(mixed $value): string
    {
        $text = (string) $value;
        if (str_contains($text, ',') || str_contains($text, '"') || str_contains($text, "\n")) {
            return '"' . str_replace('"', '""', $text) . '"';
        }
        return $text;
    }
}

class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return "# {$this->title}\n{$header}\n{$separator}";
    }

    public function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(fn ($value): string => (string) $value, array_values($row))) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';
    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }
    $path = $outputDirectory . DIRECTORY_SEPARATOR . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ['Student' => 'Ama Mensah', 'DCIT201' => 82, 'DCIT203' => 75],
    ['Student' => 'Kojo Boateng', 'DCIT201' => 68, 'DCIT203' => 71],
    ['Student' => 'Naa Ofei', 'DCIT201' => 91, 'DCIT203' => 88],
];

$csv = new CsvExporter('Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-28');

echo "CSV Export:\n{$csv->export($rows)}\n\n";
echo "Markdown Export:\n{$markdown->export($rows)}\n\n";
echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab-scores') . "\n";
echo 'Saved Markdown: ' . saveReport($markdown, $rows, 'lab-scores') . "\n";

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $error) {
    echo "Abstract ReportExporter cannot be instantiated: {$error->getMessage()}\n";
}
