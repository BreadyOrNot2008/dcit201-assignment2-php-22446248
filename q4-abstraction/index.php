<?php
declare(strict_types=1);

// Name: Brendan Agyeman Dapaah | Student ID: 22446248 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

/** @param array<int, array<string, mixed>> $rows */
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows) . PHP_EOL);
    return 'q4-abstraction/output/' . $basename . '.' . $e->getFileExtension();
}

$rows = [
    ['Student' => 'Ama', 'Score' => 88],
    ['Student' => 'Kwame', 'Score' => 76],
    ['Student' => 'Esi', 'Score' => 94],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-28');
$md = new MarkdownExporter('Lab 1 Scores', '2026-12-28');

echo $csv->export($rows) . PHP_EOL . PHP_EOL;
echo $md->export($rows) . PHP_EOL . PHP_EOL;

echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab1') . PHP_EOL;
echo 'Saved MD:  ' . saveReport($md, $rows, 'lab1') . PHP_EOL;

try {
    /** @phpstan-ignore-next-line */
    new ReportExporter('Test', '2026-12-28');
} catch (Throwable $e) {
    echo 'Cannot instantiate ReportExporter: ' . $e->getMessage() . PHP_EOL;
}