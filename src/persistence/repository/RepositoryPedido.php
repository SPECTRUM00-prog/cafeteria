<?php
class RepositoryPedido extends Repository
{
    public function __construct()
    {
        $this->table = "pedido";
    }

    protected function toObject($row): Pedido
    {
        $obj = new Pedido();
        $obj->setId($row["id"]);
        $obj->setCliente($row["cliente"]);
        $obj->setProducto($row["producto"]);
        $obj->setCantidad((int) $row["cantidad"]);
        $obj->setEstado($row["estado"]);
        return $obj;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "cliente" => $object->getCliente(),
            "producto" => $object->getProducto(),
            "cantidad" => $object->getCantidad(),
            "estado" => $object->getEstado()
        ];
    }
}
