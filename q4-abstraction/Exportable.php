<?php
declare(strict_types=1);

/*
 * Name: NUTSUAKOR DESMOND WOEDEM YAO
 * Student ID: 22450298
 * Course: DCIT 201
 * Question: 4 - Abstraction
 */

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}