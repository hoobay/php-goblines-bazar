<?php

require_once 'classes/Category.php';
require_once 'classes/Product.php';
require_once 'classes/Cart.php';

echo "=== TEST DU PANIER ===\n\n";

// creer des categories
$electronics = new Category(1, "Électronique", "Appareils électroniques");
$books = new Category(2, "Livres", "Livres et magazines");

// creer des produits
$laptop = new Product(1, "Ordinateur portable", 899.99, $electronics, 5);
$mouse = new Product(2, "Souris sans fil", 25.50, $electronics, 15);
$book = new Product(3, "PHP pour les nuls", 29.99, $books, 3);
$keyboard = new Product(4, "Clavier mécanique", 79.99, $electronics, 0); // test rupture de stock

// creer un panier
$cart = new Cart("Jean Dupont");

echo "1. Ajout de produits au panier\n";
echo "---\n";
try {
    $cart->addProduct($laptop, 1);
    echo "Ajouté: 1x {$laptop->getName()}\n";
    
    $cart->addProduct($mouse, 2);
    echo "Ajouté: 2x {$mouse->getName()}\n";
    
    $cart->addProduct($book, 1);
    echo "Ajouté: 1x {$book->getName()}\n";
} catch (\Exception $e) {
    echo "Erreur: {$e->getMessage()}\n";
}

echo "\n" . $cart . "\n\n";

// test: ajouter plus de quantité a un produit existant
echo "2. Ajouter 1 souris supplémentaire\n";
echo "---\n";
try {
    $cart->addProduct($mouse, 1);
    echo "Quantité mise à jour\n";
} catch (\Exception $e) {
    echo "Erreur: {$e->getMessage()}\n";
}

echo "\n" . $cart . "\n\n";

// test: produit en rupture de stock
echo "3. Tentative d'ajout d'un produit en rupture de stock\n";
echo "---\n";
try {
    $cart->addProduct($keyboard, 1);
    echo "Ajouté\n";
} catch (\Exception $e) {
    echo "Erreur: {$e->getMessage()}\n";
}

// test: depassement de stock
echo "\n4. Tentative de dépassement de stock\n";
echo "---\n";
try {
    $cart->addProduct($book, 10); // stock = 3, deja 1 dans le panier
    echo "Ajouté\n";
} catch (\Exception $e) {
    echo "Erreur: {$e->getMessage()}\n";
}

// test: modif de la quantité
echo "\n5. Modifier la quantité de livres à 2\n";
echo "---\n";
try {
    $cart->updateQuantity($book, 2);
    echo "Quantité modifiée\n";
} catch (\Exception $e) {
    echo "Erreur: {$e->getMessage()}\n";
}

echo "\n" . $cart . "\n\n";

// test: retirer un produit
echo "6. Retirer la souris du panier\n";
echo "---\n";
try {
    $cart->removeProduct($mouse);
    echo "Produit retiré\n";
} catch (\Exception $e) {
    echo "Erreur: {$e->getMessage()}\n";
}

echo "\n" . $cart . "\n\n";

// Test: quantite negative
echo "7. Tentative de quantité négative\n";
echo "---\n";
try {
    $cart->updateQuantity($laptop, -5);
    echo "Quantité modifiée\n";
} catch (\Exception $e) {
    echo "Erreur: {$e->getMessage()}\n";
}

// test: mettre quantite a 0 (devrait retirer le produit)
echo "\n8. Mettre la quantité du laptop à 0\n";
echo "---\n";
try {
    $cart->updateQuantity($laptop, 0);
    echo "Produit retiré (quantité = 0)\n";
} catch (\Exception $e) {
    echo "Erreur: {$e->getMessage()}\n";
}

echo "\n" . $cart . "\n\n";

// test: vider le panier
echo "9. Vider le panier\n";
echo "---\n";
$cart->clear();
echo "Panier vidé\n";

echo "\n" . $cart . "\n";
