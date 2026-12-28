<?php

declare(strict_types=1);

// Name: Kwadwo Akore Oteng
// Student ID: 22493022
// Question 4: Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $outputDirectory . '/'
        . $basename . '.' . $exporter->getFileExtension();

    $content = $exporter->export($rows);

    if (file_put_contents($filename, $content) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filename;
}

echo "REPORT EXPORT SYSTEM\n";
echo "====================\n\n";

$rows = [
    [
        "Student ID" => "22493022",
        "Name" => "Kwadwo Akore Oteng",
        "Programme" => "Computer Science",
        "Level" => 200
    ],
    [
        "Student ID" => "22493023",
        "Name" => "Ama Mensah",
        "Programme" => "Information Technology",
        "Level" => 200
    ],
    [
        "Student ID" => "22493024",
        "Name" => "Kwame Owusu",
        "Programme" => "Computer Science",
        "Level" => 300
    ]
];

$date = date('Y-m-d H:i:s');

$csvExporter = new CsvExporter(
    "Student Academic Report",
    $date
);

$markdownExporter = new MarkdownExporter(
    "Student Academic Report",
    $date
);

// Display CSV report
echo "CSV REPORT\n";
echo "----------\n";

echo $csvExporter->export($rows);

// Display Markdown report
echo "\nMARKDOWN REPORT\n";
echo "---------------\n";

echo $markdownExporter->export($rows);

// Save both reports
echo "\nSAVING REPORTS\n";
echo "--------------\n";

$csvPath = saveReport(
    $csvExporter,
    $rows,
    "student-report"
);

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student-report"
);

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

// Demonstrate abstract class restriction
echo "\nABSTRACT CLASS TEST\n";
echo "-------------------\n";

try {
    $report = new ReportExporter(
        "Test Report",
        $date
    );
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter because it is abstract.\n";
}

echo "\nEND OF REPORT TEST\n";
