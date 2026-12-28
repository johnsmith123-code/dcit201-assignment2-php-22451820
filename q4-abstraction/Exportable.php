<?php
declare(strict_types=1);

// Name: Theophilus Yalley
// Student ID: 22451820
// Question: 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}