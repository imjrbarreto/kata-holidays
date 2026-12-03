<?php

require_once __DIR__ . '/Drink.php';

class Tab
{
    private array $drinks = [];

    public function add(string $person, string $product, int $price): int
    {
        $this->drinks[] = new Drink($person, $product, $price);

        return array_key_last($this->drinks);
    }

    public function pay(int $id): int
    {
        if (!isset($this->drinks[$id])) {
            throw new Exception('Drink does not exist.');
        }

        $drink = $this->drinks[$id];
        $drink->pay();

        return $drink->price;
    }

    public function getUnpaidTotal(): int
    {
        $total = 0;

        foreach ($this->drinks as $drink) {
            if (!$drink->isPaid()) {
                $total += $drink->price;
            }
        }

        return $total;
    }
}