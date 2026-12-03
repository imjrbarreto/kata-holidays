<?php

class Drink
{
    public string $person;
    public string $product;
    public int $price;
    private bool $paid = false;

    public function __construct(string $person, string $product, int $price)
    {
        $this->validate($person, $product, $price);

        $this->person = $person;
        $this->product = $product;
        $this->price = $price;
    }

    public function pay(): void
    {
        if ($this->paid) {
            throw new Exception('Drink is already paid.');
        }

        $this->paid = true;
    }

    public function isPaid(): bool
    {
        return $this->paid;
    }

    private function validate(string $person, string $product, int $price): void
    {
        if (trim($person) === '') {
            throw new Exception('Person cannot be empty.');
        }

        if (trim($product) === '') {
            throw new Exception('Product cannot be empty.');
        }

        if ($price <= 0) {
            throw new Exception('Price must be greater than zero.');
        }
    }
}