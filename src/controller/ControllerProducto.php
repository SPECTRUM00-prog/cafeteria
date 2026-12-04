<?php
class ControllerProducto extends Controller
{
    private static ?ControllerProducto $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryProducto();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if ($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        if ($object->getPrice() <= 0) throw new Exception("Se debe proporcionar un precio mayor a 0");
        if ($object->getCategory() === "") throw new Exception("Se debe proporcionar la categoría");
        return true;
    }

    public function main(): void
    {
        $listProducto = array();
        $errors = [];
        try {
            $listProducto = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/producto/MainProductoView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de producto";
        $objProducto = new Producto();
        $errors = [];
        $listCategoria = array();

        try {
            $repositoryCategoria = new RepositoryCategoria();
            $listCategoria = $repositoryCategoria->getAll();
            if (!empty($_POST)) {
                $objProducto->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objProducto->setName($_POST["name"]);
                $objProducto->setDescription($_POST["description"]);
                $objProducto->setPrice((float) $_POST["price"]);
                $objProducto->setCategory($_POST["category"]);
                $this->save($objProducto);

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
        require_once(__DIR__ . "/../../view/producto/dataProductoView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de producto";
        $objProducto = new Producto();
        $errors = [];
        $listCategoria = array();

        try {
            $repositoryCategoria = new RepositoryCategoria();
            $listCategoria = $repositoryCategoria->getAll();
            if (!empty($_POST)) {
                $objProducto = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/producto/dataProductoView.php");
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