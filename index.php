<?php

require_once __DIR__ . '/classes/Tab.php';

$tab = new Tab();

while (true) {
    echo PHP_EOL;
    echo "1. Order" . PHP_EOL;
    echo "2. Pay" . PHP_EOL;
    echo "3. Unpaid total" . PHP_EOL;
    echo "0. Exit" . PHP_EOL;

    $option = readline('Option: ');

    if ($option === '0') {
        break;
    }

    try {
        if ($option === '1') {
            $person = readline('Person: ');
            $product = readline('Drink: ');
            $price = readline('Price: ');

			if (!is_numeric($price)) {
				throw new Exception('Invalid price.');
			}

			$price = (int) round((float) $price * 100);

            $id = $tab->add($person, $product, $price);

			$cost = number_format($price / 100, 2);

			echo "$person ordered $product for $cost € (ID: $id)." . PHP_EOL;
            continue;
        }

        if ($option === '2') {
            $id = (int) readline('Drink ID: ');
            $price = $tab->pay($id);

            echo 'Paid: ' . ($price / 100) . ' €' . PHP_EOL;
            continue;
        }

        if ($option === '3') {
            echo 'Unpaid total: ' . ($tab->getUnpaidTotal() / 100) . ' €' . PHP_EOL;
            continue;
        }

        echo 'Invalid option.' . PHP_EOL;

    } catch (Exception $e) {
        echo $e->getMessage() . PHP_EOL;
    }
}