<?php
class AuthController {
    private $model;

    public function __construct() { $this->model = new UsuarioModel(); }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = $this->model->getByEmail($_POST['email']);
            if ($usuario && password_verify($_POST['password'], $usuario['password'])) {
                $_SESSION['usuario'] = $usuario;
                $_SESSION['rol'] = $usuario['rol'];
                header('Location: ' . APP_URL . ($usuario['rol'] === 'admin' ? '/admin/dashboard' : '/'));
                exit;
            }
            $error = 'Credenciales incorrectas';
        }
        require BASE_PATH . 'views/public/auth/login.php';
    }

    public function registro() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = ['nombre' => $_POST['nombre'], 'email' => $_POST['email'], 'password' => $_POST['password']];
            $this->model->create($data);
            header('Location: ' . APP_URL . '/login');
            exit;
        }
        require BASE_PATH . 'views/public/auth/registro.php';
    }

    public function logout() {
        session_destroy();
        header('Location: ' . APP_URL . '/login');
        exit;
    }
}