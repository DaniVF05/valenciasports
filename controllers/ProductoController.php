<?php
class ProductoController {
    private $model;

    public function __construct() { $this->model = new ProductoModel(); }

    public function home() {
        $productos = $this->model->getDestacados();
        require BASE_PATH . 'views/public/home.php';
    }

    public function catalogo() {
        $filtros = ['categoria' => $_GET['categoria'] ?? '', 'busqueda' => $_GET['busqueda'] ?? ''];
        $productos = $this->model->getAll($filtros);
        $categorias = $this->model->getCategorias();
        require BASE_PATH . 'views/public/catalogo.php';
    }

    public function detalle($id) {
        $producto = $this->model->getById($id);
        require BASE_PATH . 'views/public/producto.php';
    }
}