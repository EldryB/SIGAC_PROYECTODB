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

    public function form() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $usuario = null;
        $errores = [];

        if ($id) {
            $usuario = Usuario::obtenerPorId($id);
            if (!$usuario) {
                header("Location: usuarios.php?err=" . urlencode("El usuario solicitado no existe."));
                exit;
            }
        } else {
            $usuario = [
                'id_estado_usuario' => 1,
                'id_rol' => 3
            ];
        }

        $roles = Usuario::obtenerRoles();
        $estados = Usuario::obtenerEstados();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/usuarios/form.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: usuarios.php");
            exit;
        }

        $id = !empty($_POST['id_usuario']) ? (int)$_POST['id_usuario'] : null;
        $cedula = strtoupper(trim($_POST['cedula'] ?? ''));
        $nombres = trim($_POST['nombres'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $correo = strtolower(trim($_POST['correo'] ?? ''));
        $idRol = (int)($_POST['id_rol'] ?? 0);
        $idEstado = (int)($_POST['id_estado_usuario'] ?? 1);
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        $adminId = (int)($_SESSION['usuario']['id_usuario'] ?? 0);

        $errores = [];

        if (strlen($cedula) < 5 || strlen($cedula) > 20) {
            $errores[] = "La cédula debe tener entre 5 y 20 caracteres.";
        }

        if (strlen($nombres) < 2 || strlen($nombres) > 100) {
            $errores[] = "Los nombres deben tener entre 2 y 100 caracteres.";
        }

        if (strlen($apellidos) < 2 || strlen($apellidos) > 100) {
            $errores[] = "Los apellidos deben tener entre 2 y 100 caracteres.";
        }

        if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "Debe ingresar un correo electrónico válido.";
        }

        if ($idRol <= 0) {
            $errores[] = "Debe seleccionar un rol válido.";
        }

        if ($idEstado <= 0) {
            $errores[] = "Debe seleccionar un estado válido.";
        }

        if ($id && $id === $adminId && ($idRol !== 1 || $idEstado !== 1)) {
            $errores[] = "No puede desactivar ni retirar el rol Administrador de su propia sesión.";
        }

        if (!$id) {
            if (strlen($password) < 6) {
                $errores[] = "La contraseña debe tener al menos 6 caracteres.";
            } elseif ($password !== $passwordConfirm) {
                $errores[] = "Las contraseñas ingresadas no coinciden.";
            }
        }

        if (empty($errores) && Usuario::existeCedula($cedula, $id)) {
            $errores[] = "La cédula '{$cedula}' ya se encuentra registrada.";
        }

        if (empty($errores) && Usuario::existeCorreo($correo, $id)) {
            $errores[] = "El correo '{$correo}' ya se encuentra asignado a otro usuario.";
        }

        $datos = [
            'cedula' => $cedula,
            'nombres' => $nombres,
            'apellidos' => $apellidos,
            'correo' => $correo,
            'id_rol' => $idRol,
            'id_estado_usuario' => $idEstado,
            'password' => $password,
            'admin_id' => $adminId ?: null
        ];

        if (!empty($errores)) {
            $usuario = ['id_usuario' => $id] + $datos;
            $roles = Usuario::obtenerRoles();
            $estados = Usuario::obtenerEstados();

            require __DIR__ . '/../views/layouts/header.php';
            require __DIR__ . '/../views/usuarios/form.php';
            require __DIR__ . '/../views/layouts/footer.php';
            return;
        }

        if ($id) {
            Usuario::actualizar($id, $datos);
            if ($id === $adminId) {
                $_SESSION['usuario']['nombres'] = $nombres;
                $_SESSION['usuario']['apellidos'] = $apellidos;
                $_SESSION['usuario']['correo'] = $correo;
            }
            header("Location: usuarios.php?msg=" . urlencode("Usuario actualizado correctamente."));
            exit;
        }

        Usuario::crear($datos);
        header("Location: usuarios.php?msg=" . urlencode("Usuario registrado con éxito."));
        exit;
    }

    public function eliminar() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : null);
        $adminId = (int)($_SESSION['usuario']['id_usuario'] ?? 0);

        if (!$id) {
            header("Location: usuarios.php?err=" . urlencode("Identificador inválido."));
            exit;
        }

        // Evitamos que el administrador elimine su propia cuenta mientras está en sesión
        if ($id === $adminId) {
            header("Location: usuarios.php?err=" . urlencode("No puede eliminar su propio usuario en sesión."));
            exit;
        }

        $usuario = Usuario::obtenerPorId($id);
        if ($usuario) {
            Usuario::eliminar($id, $adminId ?: null);
            header("Location: usuarios.php?msg=" . urlencode("Usuario eliminado exitosamente."));
            exit;
        }

        header("Location: usuarios.php?err=" . urlencode("No se encontró el usuario a eliminar."));
        exit;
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
