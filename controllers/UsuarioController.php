<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    public function index() {
        $busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
        $usuarios = Usuario::obtenerTodos($busqueda);
        $mensaje = $_GET['msg'] ?? null;
        $error = $_GET['err'] ?? null;

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/usuarios/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function cambiarPassword() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        if (!$id) {
            header("Location: usuarios.php?err=" . urlencode("Identificador de usuario inválido."));
            exit;
        }

        $usuario = Usuario::obtenerPorId($id);
        if (!$usuario) {
            header("Location: usuarios.php?err=" . urlencode("El usuario solicitado no existe."));
            exit;
        }

        $errores = [];
        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/usuarios/password.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function guardarPassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: usuarios.php");
            exit;
        }

        $id = !empty($_POST['id_usuario']) ? (int)$_POST['id_usuario'] : null;
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        if (!$id) {
            header("Location: usuarios.php?err=" . urlencode("Identificador inválido."));
            exit;
        }

        $usuario = Usuario::obtenerPorId($id);
        if (!$usuario) {
            header("Location: usuarios.php?err=" . urlencode("El usuario solicitado no existe."));
            exit;
        }

        $errores = [];

        if (strlen($password) < 6) {
            $errores[] = "La nueva contraseña debe tener al menos 6 caracteres.";
        }

        if ($password !== $passwordConfirm) {
            $errores[] = "Las contraseñas ingresadas no coinciden.";
        }

        if (!empty($errores)) {
            require __DIR__ . '/../views/layouts/header.php';
            require __DIR__ . '/../views/usuarios/password.php';
            require __DIR__ . '/../views/layouts/footer.php';
            return;
        }

        $adminId = $_SESSION['usuario']['id_usuario'] ?? null;
        Usuario::cambiarPassword($id, $password, $adminId);

        header("Location: usuarios.php?msg=" . urlencode("Contraseña actualizada correctamente para " . $usuario['correo'] . "."));
        exit;
    }
}
