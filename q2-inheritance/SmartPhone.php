<?php

declare(strict_types=1);

// Name: Kwadwo Akore Oteng
// Student ID: 22493022
// Question 2: Inheritance

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        if ($storageGB <= 0) {
            throw new InvalidArgumentException(
                "Storage must be greater than zero."
            );
        }
    }

    protected function getAdditionalDetails(): string
    {
        return parent::getAdditionalDetails()
            . " - Storage: " . $this->storageGB . "GB";
    }
}
