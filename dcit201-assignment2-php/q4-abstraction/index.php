<?php
// Name: YOUR_FULL_NAME | Student ID: YOUR_STUDENT_ID | Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

chdir(__DIR__); // keeps output/ inside this question's folder

$rows = [
    ['Student ID' => '11111111', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '22222222', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '33333333', 'Name' => 'Esi Owusu', 'Score' => 91],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-28'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}

try {
    $exporters[0]->export([]);
} catch (InvalidArgumentException $e) {
    echo "Empty export: {$e->getMessage()}\n";
}
