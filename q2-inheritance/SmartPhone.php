<?php
declare(strict_types=1);

/*
 * Name: NUTSUAKOR DESMOND WOEDEM YAO
 * Student ID: 22450298
 * Course: DCIT 201
 * Question: 2 - Inheritance
 */

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    protected function getAdditionalDetails(): string
    {
        return parent::getAdditionalDetails()
            . " - Storage: " . $this->storageGB . " GB";
    }
}