<?php

declare(strict_types=1);

// Name: Kwadwo Akore Oteng
// Student ID: 22493022
// Question 1: Encapsulation

require_once 'StudentRecord.php';

echo "STUDENT ACADEMIC RECORD\n";
echo "=======================\n\n";

$student = new StudentRecord("22493022", "Kwadwo Akore Oteng");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Adding valid scores
echo "ADDING SCORES\n";

echo "DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85));

echo "MATH 223: ";
var_dump($student->addScore("MATH 223", 76));

echo "STAT 111: ";
var_dump($student->addScore("STAT 111", 68));

// Invalid score
echo "\nINVALID SCORE TEST\n";
echo "Score 105: ";
var_dump($student->addScore("DCIT 207", 105));

// Duplicate course
echo "\nDUPLICATE COURSE TEST\n";
echo "DCIT 201 again: ";
var_dump($student->addScore("DCIT 201", 90));

// Invalid course code
echo "\nINVALID COURSE CODE TEST\n";
echo "Invalid code: ";
var_dump($student->addScore("dcit201", 80));

// Display records
echo "\nACADEMIC RESULTS\n";
echo "================\n";

foreach (["DCIT 201", "MATH 223", "STAT 111"] as $course) {
    echo $course . ": ";
    echo $student->getScore($course);
    echo " | Grade: " . $student->getGrade($course) . "\n";
}

echo "\nTotal Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

// Missing course
echo "Missing course grade: ";
echo $student->getGrade("DCIT 102") . "\n";

// Empty name test
echo "\nEMPTY NAME TEST\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Private property test
echo "\nPRIVATE PROPERTY TEST\n";

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Access denied: scores is private.\n";
}

// Readonly property test
echo "\nREADONLY PROPERTY TEST\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Modification denied: student ID is readonly.\n";
}

echo "\nEND OF TEST\n";
