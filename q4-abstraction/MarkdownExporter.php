<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 4 (Abstraction)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $line = array_fill(0, count($columns), '---');
        return "# {$this->title}\n\n" . $this->formatRow($columns) . $this->formatRow($line);
    }

    protected function formatRow(array $row): string
    {
        // A | inside a value would start a new column, so write it as \|
        $values = str_replace('|', '\|', $row);
        return '| ' . implode(' | ', $values) . " |\n";
    }

    // The blank line ends the table, so the footer is not read as another row.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
