<?php
declare(strict_types=1);

// Name: Theophilus Yalley
// Student ID: 22451820
// Question: 4

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$students = [
    ["Name" => "Ama Mensah", "DCIT201" => 85, "DCIT207" => 78],
    ["Name" => "Kofi Asante", "DCIT201" => 72, "DCIT207" => 80],
    ["Name" => "Yaw Owusu", "DCIT201" => 90, "DCIT207" => 88]
];

$date = date("Y-m-d");

$csv = new CsvExporter("Student Lab Scores", $date);
$markdown = new MarkdownExporter("Student Lab Scores", $date);

echo "CSV REPORT\n";
echo "==========\n";
echo $csv->export($students);

echo "\n\nMARKDOWN REPORT\n";
echo "===============\n";
echo $markdown->export($students);

// Save both reports
echo "\n\nSAVING REPORTS\n";

echo saveReport($csv, $students, "student_scores") . "\n";
echo saveReport($markdown, $students, "student_scores") . "\n";

// Test abstract class
echo "\nABSTRACT CLASS TEST\n";

try {
    $report = new ReportExporter("Test", $date);
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}