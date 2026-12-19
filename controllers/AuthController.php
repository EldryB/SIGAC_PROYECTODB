<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    public function mostrarLogin() {
        if (usuarioAutenticado()) {
            header("Location: index.php");
            exit;
        }

        $error = $_GET['err'] ?? null;
        $mensaje = $_GET['msg'] ?? null;
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: login.php");
            exit;
        }

        $correo = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($correo === '' || $password === '') {
            $error = "Debe ingresar su correo electrónico y contraseña.";
            require __DIR__ . '/../views/auth/login.php';
            return;
        }

        $usuario = Usuario::autenticar($correo, $password);

        if ($usuario) {
            // Regeneramos el ID de sesión para evitar fijación de sesión tras autenticar
            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'id_usuario' => (int)$usuario['id_usuario'],
                'id_rol' => (int)$usuario['id_rol'],
                'nombres' => $usuario['nombres'],
                'apellidos' => $usuario['apellidos'],
                'correo' => $usuario['correo'],
                'rol' => $usuario['rol_nombre']
            ];
            header("Location: index.php");
            exit;
        }

        $error = "Credenciales incorrectas o cuenta inhabilitada.";
        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header("Location: login.php?msg=" . urlencode("Sesión cerrada correctamente."));
        exit;
    }
}
