<?php
class Producto
{
    private int $id;
    private string $name;
    private string $description;
    private float $price;
    private string $category;

    public function __construct()
    {
        $this->id = 0;
        $this->name = "";
        $this->description = "";
        $this->price = 0;
        $this->category = "";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $value): void
    {
        $this->name = $value;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $value): void
    {
        $this->description = $value;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $value): void
    {
        $this->price = $value;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $value): void
    {
        $this->category = $value;
    }

    public function toString(): string
    {
        return "[{$this->id}] {$this->name}";
    }

    public function __toString(): string
    {
        return $this->toString();
    }
}