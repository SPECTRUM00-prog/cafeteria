<?php
class RepositoryProducto extends Repository
{
    public function __construct()
    {
        $this->table = "producto";
    }

    protected function toObject($row): Producto
    {
        $obj = new Producto();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setDescription($row["description"]);
        $obj->setPrice((float) $row["price"]);
        $obj->setCategory($row["category"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "description" => $object->getDescription(),
            "price" => $object->getPrice(),
            "category" => $object->getCategory()
        ];
    }
}