<?php
class RepositoryMesa extends Repository
{
    public function __construct()
    {
        $this->table = "mesa";
    }

    protected function toObject($row): Mesa
    {
        $obj = new Mesa();
        $obj->setId($row["id"]);
        $obj->setNumero($row["numero"]);
        $obj->setCapacidad((int) $row["capacidad"]);
        $obj->setUbicacion($row["ubicacion"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "numero" => $object->getNumero(),
            "capacidad" => $object->getCapacidad(),
            "ubicacion" => $object->getUbicacion()
        ];
    }
}
