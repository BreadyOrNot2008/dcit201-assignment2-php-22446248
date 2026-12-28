<?php
declare(strict_types=1);

// Name: Brendan Agyeman Dapaah | Student ID: 22446248 | Question 4

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date,
    ) {}

    /** @param array<int, string> $columns */
    abstract protected function formatHeader(array $columns): string;

    /** @param array<string, mixed> $row */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . ' | ' . $this->stamp($this->date);
    }

    /** @param array<int, array<string, mixed>> $rows */
    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0);
        }

        $lines = [$this->formatHeader(array_keys($rows[0]))];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines);
    }
}