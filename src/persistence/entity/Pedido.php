<?php
class Pedido
{
    private int $id;
    private string $cliente;
    private string $producto;
    private int $cantidad;
    private string $estado;

    public function __construct()
    {
        $this->id = 0;
        $this->cliente = "";
        $this->producto = "";
        $this->cantidad = 0;
        $this->estado = "";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getCliente(): string
    {
        return $this->cliente;
    }

    public function setCliente(string $value): void
    {
        $this->cliente = $value;
    }

    public function getProducto(): string
    {
        return $this->producto;
    }

    public function setProducto(string $value): void
    {
        $this->producto = $value;
    }

    public function getCantidad(): int
    {
        return $this->cantidad;
    }

    public function setCantidad(int $value): void
    {
        $this->cantidad = $value;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function setEstado(string $value): void
    {
        $this->estado = $value;
    }

    public function toString(): string
    {
        return "[{$this->id}] Pedido de {$this->cliente}";
    }

    public function __toString(): string
    {
        return $this->toString();
    }
}
