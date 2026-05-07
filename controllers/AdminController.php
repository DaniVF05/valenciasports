<?php
class AdminController {
    private $pedidoModel;
    private $productoModel;
    private $usuarioModel;

    public function __construct() {
        $this->pedidoModel = new PedidoModel();
        $this->productoModel = new ProductoModel();
        $this->usuarioModel = new UsuarioModel();
    }

    private function requireAdmin() {
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
            header('Location: ' . APP_URL . '/login'); exit;
        }
    }

    public function dashboard() {
        $this->requireAdmin();
        $kpis = $this->pedidoModel->getKPIs();
        $ventasMes = $this->pedidoModel->getVentasPorMes();
        require BASE_PATH . 'views/admin/dashboard.php';
    }

    public function productos() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'create') $this->productoModel->create($_POST);
            elseif ($action === 'update') $this->productoModel->update($_POST['id'], $_POST);
            elseif ($action === 'delete') $this->productoModel->delete($_POST['id']);
        }
        $productos = $this->productoModel->getAll();
        $categorias = $this->productoModel->getCategorias();
        $marcas = $this->productoModel->getMarcas();
        require BASE_PATH . 'views/admin/productos.php';
    }

    public function pedidos() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->pedidoModel->updateEstado($_POST['id'], $_POST['estado']);
        }
        $pedidos = $this->pedidoModel->getAll();
        require BASE_PATH . 'views/admin/pedidos.php';
    }

    public function usuarios() {
        $this->requireAdmin();
        $usuarios = $this->usuarioModel->getAll();
        require BASE_PATH . 'views/admin/usuarios.php';
    }
}