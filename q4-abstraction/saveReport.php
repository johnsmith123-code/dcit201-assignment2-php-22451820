<?php
declare(strict_types=1);

// Name: Theophilus Yalley
// Student ID: 22451820
// Question: 4

require_once "Exportable.php";

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filename = $basename . "." . $e->getFileExtension();
    $filepath = $folder . "/" . $filename;

    file_put_contents($filepath, $e->export($rows));

    return "output/" . $filename;
}