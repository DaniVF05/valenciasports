<?php
class PedidoController {
    private $model;

    public function __construct() { $this->model = new PedidoModel(); }

    public function carrito() { require BASE_PATH . 'views/public/carrito.php'; }

    public function checkout() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $carrito = json_decode($_POST['carrito'], true);
            $total = array_sum(array_map(fn($i) => $i['precio'] * $i['cantidad'], $carrito));
            $pedidoData = [
                'usuario_id' => $_SESSION['usuario']['id'] ?? null,
                'total' => $total,
                'estado' => 'pendiente',
                'direccion_envio' => $_POST['direccion']
            ];
            $items = array_map(fn($i) => [
                'producto_id' => $i['id'],
                'cantidad' => $i['cantidad'],
                'precio_unitario' => $i['precio']
            ], $carrito);
            $this->model->create($pedidoData, $items);
            header('Location: ' . APP_URL . '/?success=1');
            exit;
        }
        require BASE_PATH . 'views/public/checkout.php';
    }
}