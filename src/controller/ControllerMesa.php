<?php
class ControllerMesa extends Controller
{
    private static ?ControllerMesa $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryMesa();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getNumero() === "") throw new Exception("Se debe proporcionar un número de mesa");
        if ($object->getCapacidad() <= 0) throw new Exception("Se debe proporcionar una capacidad mayor a 0");
        if ($object->getUbicacion() === "") throw new Exception("Se debe proporcionar una ubicación");
        return true;
    }

    public function main(): void
    {
        $listMesa = array();
        $errors = [];
        try {
            $listMesa = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/mesa/MainMesaView.php");
        return;
    }

    public function new(): void
    {
        $titleDlg = "Agregar información de mesa";
        $objMesa = new Mesa();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objMesa->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objMesa->setNumero($_POST["numero"]);
                $objMesa->setCapacidad((int) $_POST["capacidad"]);
                $objMesa->setUbicacion($_POST["ubicacion"]);
                $this->save($objMesa);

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
        require_once(__DIR__ . "/../../view/mesa/dataMesaView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar información de mesa";
        $objMesa = new Mesa();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objMesa = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once(__DIR__ . "/../../view/mesa/dataMesaView.php");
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
