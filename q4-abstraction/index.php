<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 4 (Abstraction)

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// Work from this folder, so output/ is created here wherever the program is run from.
chdir(__DIR__);

$rows = [
    ['ID' => '10987654', 'Name' => 'Ama Mensah', 'Lab 1' => 18, 'Lab 2' => 15.5],
    ['ID' => '10987655', 'Name' => 'Kofi Boateng', 'Lab 1' => 12, 'Lab 2' => 17],
    ['ID' => '10987656', 'Name' => 'Asante, Yaw', 'Lab 1' => 20, 'Lab 2' => 19],
    ['ID' => '10987657', 'Name' => 'Efua Owusu', 'Lab 1' => 9.5, 'Lab 2' => 14],
];

// A fixed date, so the saved files do not change every time the program runs.
$title = 'DCIT 201 Lab Scores';
$date = '2026-12-28';
$csv = new CsvExporter($title, $date);
$markdown = new MarkdownExporter($title, $date);

echo "--- CSV ---\n";
echo $csv->export($rows);

echo "--- Markdown ---\n";
echo $markdown->export($rows);

echo "--- Saved files ---\n";
foreach ([$csv, $markdown] as $exporter) {
    $path = saveReport($exporter, $rows, 'lab-scores');
    $same = file_get_contents($path) === $exporter->export($rows);
    echo "{$path}: " . ($same ? 'OK' : 'WRONG') . "\n";
}

echo "--- Special characters ---\n";
$special = [['Name' => 'Ama "AJ" Mensah', 'Note' => 'Late | excused']];
echo $csv->export($special);
echo $markdown->export($special);

echo "--- Cases that should fail ---\n";
try {
    new ReportExporter($title, $date);
    echo "WRONG: ReportExporter was created\n";
} catch (Error $e) {
    echo "ReportExporter caught: {$e->getMessage()}\n";
}
try {
    $csv->export([]);
    echo "WRONG: an empty report was exported\n";
} catch (InvalidArgumentException $e) {
    echo "Empty report caught: {$e->getMessage()}\n";
}
