<?php

declare(strict_types=1);

// Name: Kwadwo Akore Oteng
// Student ID: 22493022
// Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        if (empty($columns)) {
            return $output;
        }

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "| "
            . implode(" | ", array_fill(0, count($columns), "---"))
            . " |\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace("|", "\\|", (string) $value),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
