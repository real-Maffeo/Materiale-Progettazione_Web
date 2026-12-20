<?php
// Show all errors while developing
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once "./Catalog.php";
require_once "./PhysicalProduct.php";
require_once "./DigitalProduct.php";

// Hardcoded data
$catalog = new Catalog();

$p1 = new PhysicalProduct(id: 1, name: 'Mouse SuperPro', price: 29.90, shippingCost: 4.99);
$p2 = new PhysicalProduct(id: 2, name: 'Monitor 27"', price: 189.00, shippingCost: 9.99);
$p3 = new DigitalProduct(id: 3, name: 'E-book PHP Lezioni e Esercizi', price: 24.90);
$p4 = new DigitalProduct(id: 4, name: 'Corso Video Progettazione Web', price: 99.00);

$catalog->addProduct($p1);
$catalog->addProduct($p2);
$catalog->addProduct($p3);
$catalog->addProduct($p4);

// Applica uno sconto di esempio 
// Lo sconto può essere applicato sia ai prodotti digitali che a quelli fisici
$p1->applyDiscount(5);  // -5% su Mouse
$p3->applyDiscount(20); // -20% su E-book (poi ulteriore -10% automatico)

?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catalogo Prodotti</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Catalogo Prodotti</h1>
    <p class="subtitle">Esercizio PHP OOP (classi, ereditarietà, interfacce)</p>

    <div class="notice">
        <strong>Note:</strong> I prodotti digitali hanno <em>sconto automatico 10%</em> sul prezzo base.
    </div>

    <?php echo $catalog->renderHtmlTable(); ?>

</div>
</body>
</html>
