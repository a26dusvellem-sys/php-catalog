<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

$products = [
    [
        "id" => 1,
        "name" => "Monitor",
        "category" => "Hardware",
        "price" => 189
    ],
    [
        "id" => 2,
        "name" => "Teclat",
        "category" => "Perifèrics",
        "price" => 49
    ],
    [
        "id" => 3,
        "name" => "Ratolí",
        "category" => "Perifèrics",
        "price" => 29
    ]
];

function priceLabel($price) {

    if ($price < 50) {
        return "Producte econòmic";
    }   
    elseif ($price <= 150) {
        return "Preu mitjà";
    }
    else {
        return "Producte premium";
    }

}



?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Catàleg PHP</title>
</head>

<body>

    <h1>Catàleg de productes</h1>

    <?php foreach ($products as $product): ?>

        <article>

            <h2><?= htmlspecialchars($product["name"]) ?></h2>

            <p>
                Categoria:
                <?= htmlspecialchars($product["category"]) ?>
            </p>

            <p>
                Preu:
                <?= $product["price"] ?> €
            </p>

            <p>
                <?= priceLabel($product["price"]) ?>
            </p>

        </article>

        <hr>

    <?php endforeach; ?>

</body>
</html>