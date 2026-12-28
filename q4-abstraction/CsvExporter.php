<?php
declare(strict_types=1);

// Name: Brendan Agyeman Dapaah | Student ID: 22446248 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(static fn(mixed $v): string => (string) $v, $row));
    }
}