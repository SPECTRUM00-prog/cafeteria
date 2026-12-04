<?php
class Empleado
{
    private int $id;
    private string $name;
    private string $phone;
    private string $email;
    private string $puesto;

    public function __construct()
    {
        $this->id = 0;
        $this->name = "";
        $this->phone = "";
        $this->email = "";
        $this->puesto = "";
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

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $value): void
    {
        $this->phone = $value;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $value): void
    {
        $this->email = $value;
    }

    public function getPuesto(): string
    {
        return $this->puesto;
    }

    public function setPuesto(string $value): void
    {
        $this->puesto = $value;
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
