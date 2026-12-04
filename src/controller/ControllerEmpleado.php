<?php
class ControllerEmpleado extends Controller
{
    private static ?ControllerEmpleado $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryEmpleado();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if ($object->getPhone() === "") throw new Exception("Se debe proporcionar un teléfono");
        if ($object->getEmail() === "") throw new Exception("Se debe proporcionar un correo");
        if ($object->getPuesto() === "") throw new Exception("Se debe proporcionar un puesto");
        return true;
    }

    public function main(): void
    {
        $listEmpleado = array();
        $errors = [];
        try {
            $listEmpleado = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/empleado/MainEmpleadoView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de empleado";
        $objEmpleado = new Empleado();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objEmpleado->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objEmpleado->setName($_POST["name"]);
                $objEmpleado->setPhone($_POST["phone"]);
                $objEmpleado->setEmail($_POST["email"]);
                $objEmpleado->setPuesto($_POST["puesto"]);
                $this->save($objEmpleado);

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
        require_once(__DIR__ . "/../../view/empleado/dataEmpleadoView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de empleado";
        $objEmpleado = new Empleado();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objEmpleado = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/empleado/dataEmpleadoView.php");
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
