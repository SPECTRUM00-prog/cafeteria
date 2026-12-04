<?php
class RepositoryEmpleado extends Repository
{
    public function __construct()
    {
        $this->table = "empleado";
    }

    protected function toObject($row): Empleado
    {
        $obj = new Empleado();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setPhone($row["phone"]);
        $obj->setEmail($row["email"]);
        $obj->setPuesto($row["puesto"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "phone" => $object->getPhone(),
            "email" => $object->getEmail(),
            "puesto" => $object->getPuesto()
        ];
    }
}
