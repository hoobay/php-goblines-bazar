<?php

use Product;

class Cart
{
    private array $items = [];
    private ?string $customer;

    // construct
    public function __construct(?string $customer = null)
    {
        $this->customer = $customer;
    }

    // getters
    public function getItems(): array
    {
        return $this->items;
    }

    public function getCustomer(): ?string
    {
        return $this->customer;
    }

    // setter
    public function setCustomer(?string $customer): void
    {
        $this->customer = $customer;
    }

    // ajouter au panier
    public function addProduct(Product $product, int $quantity = 1): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException("La quantité doit être positive.");
        }

        if (!$product->isAvailable()) {
            throw new \RuntimeException("Le produit '{$product->getName()}' n'est pas disponible.");
        }

        $productId = $product->getId();

        // si produit déjà dans panier
        if (isset($this->items[$productId])) {
            $newQuantity = $this->items[$productId]['quantity'] + $quantity;
            
            if ($newQuantity > $product->getStock()) {
                throw new \RuntimeException(
                    "Stock insuffisant pour '{$product->getName()}'. Stock disponible: {$product->getStock()}"
                );
            }
            
            $this->items[$productId]['quantity'] = $newQuantity;
        } else {
            // nv produit
            if ($quantity > $product->getStock()) {
                throw new \RuntimeException(
                    "Stock insuffisant pour '{$product->getName()}'. Stock disponible: {$product->getStock()}"
                );
            }
            
            $this->items[$productId] = [
                'product' => $product,
                'quantity' => $quantity
            ];
        }
    }

    // retirer completement un produit
    public function removeProduct(Product $product): void
    {
        $productId = $product->getId();
        
        if (!isset($this->items[$productId])) {
            throw new \RuntimeException("Le produit '{$product->getName()}' n'est pas dans le panier.");
        }
        
        unset($this->items[$productId]);
    }

    // modifier la quantité d'un produit
    public function updateQuantity(Product $product, int $quantity): void
    {
        if ($quantity < 0) {
            throw new \InvalidArgumentException("La quantité ne peut pas être négative.");
        }

        $productId = $product->getId();

        if (!isset($this->items[$productId])) {
            throw new \RuntimeException("Le produit '{$product->getName()}' n'est pas dans le panier.");
        }

        // si quantité = 0 -> on retire le produit
        if ($quantity === 0) {
            $this->removeProduct($product);
            return;
        }

        // verif stock
        if ($quantity > $product->getStock()) {
            throw new \RuntimeException(
                "Stock insuffisant pour '{$product->getName()}'. Stock disponible: {$product->getStock()}"
            );
        }

        $this->items[$productId]['quantity'] = $quantity;
    }

    // calcul total du panier
    public function getTotal(): float
    {
        $total = 0.0;
        
        foreach ($this->items as $item) {
            $total += $item['product']->getPrice() * $item['quantity'];
        }
        
        return $total;
    }

    // avoir nb d'articles
    public function getTotalItems(): int
    {
        $count = 0;
        
        foreach ($this->items as $item) {
            $count += $item['quantity'];
        }
        
        return $count;
    }

    // verif panier vide
    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    // vider le panier
    public function clear(): void
    {
        $this->items = [];
    }

    // afficher contenu du panier
    public function __toString(): string
    {
        if ($this->isEmpty()) {
            return "Panier vide" . ($this->customer ? " pour {$this->customer}" : "");
        }

        $output = "=== PANIER" . ($this->customer ? " de {$this->customer}" : "") . " ===\n";
        
        foreach ($this->items as $item) {
            $product = $item['product'];
            $quantity = $item['quantity'];
            $subtotal = $product->getPrice() * $quantity;
            
            $output .= sprintf(
                "- %s x%d (%.2f€/u) = %.2f€\n",
                $product->getName(),
                $quantity,
                $product->getPrice(),
                $subtotal
            );
        }
        
        $output .= sprintf(
            "---\nTotal articles: %d\nMontant total: %.2f€",
            $this->getTotalItems(),
            $this->getTotal()
        );
        
        return $output;
    }
}
