<?php
declare(strict_types=1);

/*
 * Name: NUTSUAKOR DESMOND WOEDEM YAO
 * Student ID: 22450298
 * Course: DCIT 201
 * Question: 4 - Abstraction
 */

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . '/'
        . $basename . '.' . $exporter->getFileExtension();

    $result = file_put_contents(
        $filePath,
        $exporter->export($rows)
    );

    if ($result === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}