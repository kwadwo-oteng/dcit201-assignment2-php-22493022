<?php

declare(strict_types=1);

// Name: Kwadwo Akore Oteng
// Student ID: 22493022
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price = round(
            $this->price * (1 - $percent / 100),
            2
        );
    }

    protected function getAdditionalDetails(): string
    {
        return "";
    }

    final public function getSummary(): string
    {
        return sprintf(
            "%s (%s) - GHS %.2f%s",
            $this->name,
            $this->sku,
            $this->price,
            $this->getAdditionalDetails()
        );
    }
}
