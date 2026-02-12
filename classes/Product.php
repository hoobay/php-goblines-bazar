<?php

use Category;

class Product
{
    private int $id;
    private string $name;
    private float $price;
    private Category $category;
    private int $stock;

    public function __construct(
        int $id,
        string $name,
        float $price,
        Category $category,
        int $stock = 0
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
        $this->stock = $stock;
    }

    // getters
    public function getId(): int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getPrice(): float
    {
        return $this->price;
    }    
    public function getCategory(): Category
    {
        return $this->category;
    }
    public function getStock(): int
    {
        return $this->stock;
    }

    // setters
    public function setName(string $name): void
    {
        $this->name = $name;
    }       
    public function setPrice(float $price): void
    {
        $this->price = $price;
    }       
    public function setCategory(Category $category): void
    {
        $this->category = $category;
    }       
    public function setStock(int $stock): void
    {
        $this->stock = $stock;
    }   

    // méthodes
    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    public function reduceStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException("La quantité doit être positive.");
        }
        if ($this->stock < $quantity) {
            throw new \RuntimeException("Stock insuffisant");
        }
        $this->stock -= $quantity;
    }
    
    // tostring
    public function __toString(): string
    {
        return sprintf(
            "Produit #%d: %s (%.2f€) - Catégorie: %s - Stock: %d",
            $this->id,
            $this->name,
            $this->price,
            $this->category->getName(),
            $this->stock
        );
    }
}


