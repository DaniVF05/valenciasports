<?php
class AuthController {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $usuario = $this->model->getByEmail($email);

            if ($usuario && password_verify($password, $usuario['password'])) {
                // Sesión exitosa
                $_SESSION['usuario'] = $usuario;
                $_SESSION['rol']     = $usuario['rol'];

                // ── Redirigir a donde estaba antes (checkout u otro) ──
                if (isset($_SESSION['redirect_after_login'])) {
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header('Location: ' . $redirect);
                    exit;
                }

                // Redirigir según rol
                if ($usuario['rol'] === 'admin') {
                    header('Location: ' . APP_URL . '/admin');
                } else {
                    header('Location: ' . APP_URL);
                }
                exit;
            }

            $error = 'Credenciales incorrectas. Verifica tu email y contraseña.';
        }

        require BASE_PATH . 'views/public/auth/login.php';
    }

    public function registro() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre   = trim($_POST['nombre']   ?? '');
            $email    = trim($_POST['email']    ?? '');
            $password = $_POST['password']      ?? '';
            $confirm  = $_POST['password_confirm'] ?? '';

            // Validaciones
            if (empty($nombre) || empty($email) || empty($password)) {
                $error = 'Todos los campos obligatorios deben estar completos.';
                require BASE_PATH . 'views/public/auth/registro.php';
                return;
            }

            if ($password !== $confirm) {
                $error = 'Las contraseñas no coinciden.';
                require BASE_PATH . 'views/public/auth/registro.php';
                return;
            }

            if (strlen($password) < 6) {
                $error = 'La contraseña debe tener al menos 6 caracteres.';
                require BASE_PATH . 'views/public/auth/registro.php';
                return;
            }

            // Verificar si el email ya existe
            $existente = $this->model->getByEmail($email);
            if ($existente) {
                $error = 'Ya existe una cuenta con ese correo electrónico.';
                require BASE_PATH . 'views/public/auth/registro.php';
                return;
            }

            // Crear usuario
            $data = [
                'nombre'   => $nombre,
                'email'    => $email,
                'password' => $password, // el modelo hace el hash
                'rol'      => 'cliente',
            ];

            $resultado = $this->model->create($data);

            if ($resultado) {
                header('Location: ' . APP_URL . '/login?registro=exitoso');
                exit;
            } else {
                $error = 'Ocurrió un error al crear la cuenta. Intenta de nuevo.';
            }
        }

        require BASE_PATH . 'views/public/auth/registro.php';
    }

    public function logout() {
        session_destroy();
        header('Location: ' . APP_URL . '/login');
        exit;
    }
}