<?php
class RepositoryCategoria extends Repository
{
    public function __construct()
    {
        $this->table = "categoria";
    }

    protected function toObject($row): Categoria
    {
        $obj = new Categoria();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setDescription($row["description"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "description" => $object->getDescription()
        ];
    }
}