<?php

declare(strict_types=1);

// Name: Kwadwo Akore Oteng
// Student ID: 22493022
// Question 4: Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $stream = fopen('php://temp', 'r+');

        fputcsv($stream, $columns, ',', '"', '');

        rewind($stream);
        $result = stream_get_contents($stream);

        fclose($stream);

        return $result;
    }

    protected function formatRow(array $row): string
    {
        $stream = fopen('php://temp', 'r+');

        fputcsv($stream, array_values($row), ',', '"', '');

        rewind($stream);
        $result = stream_get_contents($stream);

        fclose($stream);

        return $result;
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
