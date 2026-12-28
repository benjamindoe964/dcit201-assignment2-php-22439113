<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 4 (Abstraction)

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    // The title is left out so that the column names are on the first line,
    // which is where spreadsheets look for them.
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $values[] = $this->quote((string) $value);
        }
        return implode(',', $values) . "\n";
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    // A value that contains a comma, a quote or a new line must be put in quotes,
    // and any quote inside it is doubled. Otherwise it would split into two columns.
    private function quote(string $value): string
    {
        if (strpbrk($value, ",\"\r\n") === false) {
            return $value;
        }
        return '"' . str_replace('"', '""', $value) . '"';
    }
}
