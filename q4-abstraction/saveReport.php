<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 4 (Abstraction)

require_once __DIR__ . '/Exportable.php';

// Accepts any Exportable, so it works for every kind of report.
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $content = $e->export($rows);

    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = "output/{$basename}.{$e->getFileExtension()}";
    if (file_put_contents($path, $content) === false) {
        throw new RuntimeException("Could not save {$path}");
    }
    return $path;
}
