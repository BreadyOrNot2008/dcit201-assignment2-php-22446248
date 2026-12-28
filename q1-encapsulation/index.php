<?php
declare(strict_types=1);

// Name: Brendan Agyeman Dapaah | Student ID: 22446248 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('11223344', '  Ama Mensah  ');
echo 'Name: ' . $record->getName() . ' | ID: ' . $record->studentId . PHP_EOL;

var_dump($record->addScore('DCIT 201', 85.0));
var_dump($record->addScore('MATH 223', 72.5));
var_dump($record->addScore('DCIT 201', 90.0));
var_dump($record->addScore('DCIT 201', 105.0));
var_dump($record->addScore('dcit201', 80.0));

echo 'Count: ' . $record->getCourseCount() . ' | Avg: ' . $record->getAverage() . PHP_EOL;
echo 'DCIT 201: ' . $record->getGrade('DCIT 201') . ' | STAT 111: ' . $record->getGrade('STAT 111') . PHP_EOL;

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}

try {
    /** @phpstan-ignore-next-line */
    echo $record->scores['DCIT 201'];
} catch (Throwable $e) {
    echo 'Private $scores blocked: ' . $e->getMessage() . PHP_EOL;
}

try {
    /** @phpstan-ignore-next-line */
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo 'Readonly $studentId blocked: ' . $e->getMessage() . PHP_EOL;
}