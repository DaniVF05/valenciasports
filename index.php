<?php
require_once 'config/app.php';

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$parts = explode('/', $url);

$controller = $parts[0] ?? '';
$action = $parts[1] ?? '';
$param = $parts[2] ?? null;

switch ($controller) {
    case '':
        $c = new ProductoController(); $c->home(); break;
    case 'catalogo':
        $c = new ProductoController(); $c->catalogo(); break;
    case 'producto':
        $c = new ProductoController(); $c->detalle($action); break;
    case 'carrito':
        $c = new PedidoController(); $c->carrito(); break;
    case 'checkout':
        $c = new PedidoController(); $c->checkout(); break;
    case 'login':
        $c = new AuthController(); $c->login(); break;
    case 'registro':
        $c = new AuthController(); $c->registro(); break;
    case 'logout':
        $c = new AuthController(); $c->logout(); break;
    case 'admin':
        $c = new AdminController();
        match($action) {
            'productos' => $c->productos(),
            'pedidos'   => $c->pedidos(),
            'usuarios'  => $c->usuarios(),
            default     => $c->dashboard()
        };
        break;
    default:
        echo '404 - Página no encontrada';
}