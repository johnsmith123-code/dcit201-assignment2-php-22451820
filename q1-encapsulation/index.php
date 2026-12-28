<?php
declare(strict_types=1);

// Name: Theophilus Yalley
// Student ID: 22451820
// Question: 1 - Encapsulation

require_once "StudentRecord.php";

try {
    $student = new StudentRecord("22451820", "Theophilus Yalley");

    echo "STUDENT ACADEMIC RECORD\n";
    echo "=======================\n";

    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";

    echo "ADDING SCORES\n";

    var_dump($student->addScore("DCIT 201", 85.0));
    var_dump($student->addScore("DCIT 202", 76.0));
    var_dump($student->addScore("DCIT 203", 68.0));
    var_dump($student->addScore("DCIT 204", 42.0));

    echo "\nTESTING INVALID SCORES\n";

    var_dump($student->addScore("DCIT 205", 110.0));

    echo "\nTESTING DUPLICATE COURSE\n";

    var_dump($student->addScore("DCIT 201", 90.0));

    echo "\nTESTING INVALID COURSE CODE\n";

    var_dump($student->addScore("dcit201", 80.0));

    echo "\nACADEMIC SUMMARY\n";

    echo "Number of Courses: " . $student->getCourseCount() . "\n";
    echo "Average Score: " . $student->getAverage() . "\n";

    echo "\nGRADES\n";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 202: " . $student->getGrade("DCIT 202") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
    echo "DCIT 204: " . $student->getGrade("DCIT 204") . "\n";
    echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";

    echo "\nTESTING EMPTY NAME\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    echo "\nTESTING PRIVATE PROPERTY\n";

    try {
        echo $student->scores;
    } catch (Error $e) {
        echo "Error: Cannot access private scores property.\n";
    }

    echo "\nTESTING READONLY PROPERTY\n";

    try {
        $student->studentId = "12345678";
    } catch (Error $e) {
        echo "Error: Cannot modify readonly student ID.\n";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}
echo "\nTESTING INVALID STUDENT ID\n";

try {
    $invalidStudent = new StudentRecord("12345", "John Mensah");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}