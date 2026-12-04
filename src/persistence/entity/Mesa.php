<?php
class Mesa
{
    private int $id;
    private string $numero;
    private int $capacidad;
    private string $ubicacion;

    public function __construct()
    {
        $this->id = 0;
        $this->numero = "";
        $this->capacidad = 0;
        $this->ubicacion = "";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getNumero(): string
    {
        return $this->numero;
    }

    public function setNumero(string $value): void
    {
        $this->numero = $value;
    }

    public function getCapacidad(): int
    {
        return $this->capacidad;
    }

    public function setCapacidad(int $value): void
    {
        $this->capacidad = $value;
    }

    public function getUbicacion(): string
    {
        return $this->ubicacion;
    }

    public function setUbicacion(string $value): void
    {
        $this->ubicacion = $value;
    }

    public function toString(): string
    {
        return "[{$this->id}] Mesa {$this->numero}";
    }

    public function __toString(): string
    {
        return $this->toString();
    }
}
