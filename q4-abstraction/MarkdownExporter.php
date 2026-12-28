<?php
declare(strict_types=1);

// Name: Brendan Agyeman Dapaah | Student ID: 22446248 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return '# ' . $this->title . PHP_EOL . PHP_EOL . $header . PHP_EOL . $divider;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(static fn(mixed $v): string => (string) $v, $row)) . ' |';
    }
}