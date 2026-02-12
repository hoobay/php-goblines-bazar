<?php
declare(strict_types=1);

require_once 'classes/Category.php';
require_once 'classes/Product.php';

// création catégories
$fantasy = new Category(1, "Fantasy", "Articles magiques et fantastiques");
$electronics = new Category(2, "Électronique", "Appareils high-tech");
$clothing = new Category(3, "Vêtements", "Tenues pour aventuriers");

// création produits
$products = [
    new Product(1, "Épée de Gobelin", 49.99, $fantasy, 10),
    new Product(2, "Bâton magique", 79.99, $fantasy, 5),
    new Product(3, "Téléphone portable", 299.99, $electronics, 15),
    new Product(4, "Cape d'invisibilité", 199.99, $clothing, 3),
    new Product(5, "Casque audio", 59.99, $electronics, 0) // test rupture stock
];

// affichage catégories
echo "=== CATÉGORIES ===\n";
echo $fantasy . "\n";
echo $electronics . "\n";
echo $clothing . "\n\n";

// affichage produits
echo "=== PRODUITS ===\n";
foreach ($products as $product) {
    echo $product . "\n";
    echo "Disponible: " . ($product->isAvailable() ? "OUI" : "NON") . "\n\n";
}

// test éduction stock
echo "=== TEST DE RÉDUCTION DE STOCK ===\n";
try {
    $products[0]->reduceStock(3);
    echo "Réduction de stock réussie pour l'épée de Gobelin. Nouveau stock: " . $products[0]->getStock() . "\n";

    // test réduction excessive
    $products[0]->reduceStock(10);
} catch (\Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
