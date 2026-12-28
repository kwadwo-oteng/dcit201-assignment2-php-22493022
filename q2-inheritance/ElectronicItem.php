<?php

declare(strict_types=1);

// Name: Kwadwo Akore Oteng
// Student ID: 22493022
// Question 2: Inheritance

require_once 'Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException(
                "Warranty cannot be negative."
            );
        }
    }

    protected function getAdditionalDetails(): string
    {
        return " - Warranty: " . $this->warrantyMonths . " months";
    }
}
