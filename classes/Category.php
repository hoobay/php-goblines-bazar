<?php
class Category {
    private int $id;
    private string $name;
    private ?string $description;

    // construct
    public function __construct(int $id, string $name, ?string $description = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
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
    public function getDescription(): ?string
    {
        return $this->description;
    }
    
    // setters
    public function setName(string $name): void
    {
        $this->name = $name;
    }    
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    // tostring
    public function __toString(): string
    {
        return sprintf(
            "Catégorie #%d: %s%s",
            $this->id,
            $this->name,
            $this->description ? " - " . $this->description : ""
        );
    }
}