<?php
declare(strict_types=1);

// Name: Doe Benjamin Mawuenyegah
// Student ID: 22439113
// DCIT 201 Assignment 2 - Question 4 (Abstraction)

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
