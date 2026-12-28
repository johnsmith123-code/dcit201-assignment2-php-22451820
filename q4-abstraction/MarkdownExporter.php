<?php
declare(strict_types=1);

// Name: Theophilus Yalley
// Student ID: 22451820
// Question: 4

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "| " . implode(" | ", $columns) . " |";

        $separator = "|"
            . implode("|", array_fill(0, count($columns), " --- "))
            . "|";

        return "# " . $this->title . "\n"
            . $header . "\n"
            . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}