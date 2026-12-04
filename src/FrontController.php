<?php
class FrontController
{
    private $prefix;

    public function __construct($prefix = "")
    {
        $this->prefix = $prefix;
    }

    public function getRoute()
    {
        global $base;
        $uri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
        $route = $uri;
        if ($this->prefix !== "") {
            $route = str_replace($this->prefix, "", $uri);
        }
        if ($route === "" || $route === false) {
            $route = "/";
        }

        $rutasProtegidas = [
            "/user/main",
            "/user/edit",
            "/user/delete",
            "/producto/main",
            "/producto/new",
            "/producto/edit",
            "/producto/delete",
            "/categoria/main",
            "/categoria/new",
            "/categoria/edit",
            "/categoria/delete",
            "/empleado/main",
            "/empleado/new",
            "/empleado/edit",
            "/empleado/delete",
            "/mesa/main",
            "/mesa/new",
            "/mesa/edit",
            "/mesa/delete",
            "/pedido/main",
            "/pedido/new",
            "/pedido/edit",
            "/pedido/delete"
        ];
        if (in_array($route, $rutasProtegidas) && empty($_SESSION)) {
            header("Location: " . $this->prefix . "/user/login");
            return;
        }

        switch ($route) {
            case "/user/main":
                ControllerUser::getInstance()->main();
                break;
            case "/user/new":
                ControllerUser::getInstance()->new();
                break;
            case "/user/edit":
                ControllerUser::getInstance()->edit();
                break;
            case "/user/delete":
                ControllerUser::getInstance()->delete();
                break;
            case "/user/login":
                ControllerUser::getInstance()->login();
                break;
            case "/user/logout":
                ControllerUser::getInstance()->logout();
                break;
            case "/producto/main":
                ControllerProducto::getInstance()->main();
                break;
            case "/producto/new":
                ControllerProducto::getInstance()->new();
                break;
            case "/producto/edit":
                ControllerProducto::getInstance()->edit();
                break;
            case "/producto/delete":
                ControllerProducto::getInstance()->delete();
                break;
            case "/categoria/main":
                ControllerCategoria::getInstance()->main();
                break;
            case "/categoria/new":
                ControllerCategoria::getInstance()->new();
                break;
            case "/categoria/edit":
                ControllerCategoria::getInstance()->edit();
                break;
            case "/categoria/delete":
                ControllerCategoria::getInstance()->delete();
                break;
            case "/empleado/main":
                ControllerEmpleado::getInstance()->main();
                break;
            case "/empleado/new":
                ControllerEmpleado::getInstance()->new();
                break;
            case "/empleado/edit":
                ControllerEmpleado::getInstance()->edit();
                break;
            case "/empleado/delete":
                ControllerEmpleado::getInstance()->delete();
                break;
            case "/mesa/main":
                ControllerMesa::getInstance()->main();
                break;
            case "/mesa/new":
                ControllerMesa::getInstance()->new();
                break;
            case "/mesa/edit":
                ControllerMesa::getInstance()->edit();
                break;
            case "/mesa/delete":
                ControllerMesa::getInstance()->delete();
                break;
            case "/pedido/main":
                ControllerPedido::getInstance()->main();
                break;
            case "/pedido/new":
                ControllerPedido::getInstance()->new();
                break;
            case "/pedido/edit":
                ControllerPedido::getInstance()->edit();
                break;
            case "/pedido/delete":
                ControllerPedido::getInstance()->delete();
                break;
            default:
                require_once(__DIR__ . "/../view/home.php");
                break;
        }
    }
}