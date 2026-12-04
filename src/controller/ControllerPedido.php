<?php
class ControllerPedido extends Controller
{
    private static ?ControllerPedido $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryPedido();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getCliente() === "") throw new Exception("Se debe proporcionar un cliente");
        if ($object->getProducto() === "") throw new Exception("Se debe proporcionar un producto");
        if ($object->getCantidad() <= 0) throw new Exception("Se debe proporcionar una cantidad mayor a 0");
        if ($object->getEstado() === "") throw new Exception("Se debe proporcionar un estado");
        return true;
    }

    public function main(): void
    {
        $listPedido = array();
        $errors = [];
        try {
            $listPedido = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/pedido/MainPedidoView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de pedido";
        $objPedido = new Pedido();
        $errors = [];
        $listProducto = array();

        try {
            $repositoryProducto = new RepositoryProducto();
            $listProducto = $repositoryProducto->getAll();
            if (!empty($_POST)) {
                $objPedido->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objPedido->setCliente($_POST["cliente"]);
                $objPedido->setProducto($_POST["producto"]);
                $objPedido->setCantidad((int) $_POST["cantidad"]);
                $objPedido->setEstado($_POST["estado"]);
                $this->save($objPedido);

                if (!headers_sent()) {
                    header("Location: ./main");
                } else {
                    echo "<script>window.location.href='./main';</script>";
                }
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/pedido/dataPedidoView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de pedido";
        $objPedido = new Pedido();
        $errors = [];
        $listProducto = array();

        try {
            $repositoryProducto = new RepositoryProducto();
            $listProducto = $repositoryProducto->getAll();
            if (!empty($_POST)) {
                $objPedido = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/pedido/dataPedidoView.php");
    }

    public function delete(): void
    {
        $errors = [];
        try {
            if (!empty($_POST)) {
                $this->repository->delete((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }

        if (!headers_sent()) {
            header("Location: ./main");
        } else {
            echo "<script>window.location.href='./main';</script>";
        }
        exit;
    }
}
