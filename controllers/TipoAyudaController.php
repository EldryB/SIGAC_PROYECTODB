<?php
require_once __DIR__ . '/../models/TipoAyuda.php';

class TipoAyudaController {
    public function index() {
        $busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
        $tipos = TipoAyuda::obtenerTodos($busqueda);
        $mensaje = $_GET['msg'] ?? null;
        $error = $_GET['err'] ?? null;

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/tipos_ayuda/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function form() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $tipo = null;
        $errores = [];

        if ($id) {
            $tipo = TipoAyuda::obtenerPorId($id);
            if (!$tipo) {
                header("Location: tipos_ayuda.php?err=" . urlencode("El registro solicitado no existe."));
                exit;
            }
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/tipos_ayuda/form.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: tipos_ayuda.php");
            exit;
        }

        $id = !empty($_POST['id_tipo_comunicacion']) ? (int)$_POST['id_tipo_comunicacion'] : null;
        $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
        $nombre = trim($_POST['nombre'] ?? '');
        $modulo = trim($_POST['modulo_aplicable'] ?? 'AYUDAS');
        $activo = isset($_POST['activo']) ? 1 : 0;

        $errores = [];

        if (empty($codigo) || strlen($codigo) < 2 || strlen($codigo) > 20) {
            $errores[] = "El código debe tener entre 2 y 20 caracteres.";
        }

        if (empty($nombre) || strlen($nombre) < 3 || strlen($nombre) > 100) {
            $errores[] = "El nombre debe tener entre 3 y 100 caracteres.";
        }

        $modulosValidos = ['AYUDAS', 'INTERNO', 'EXTERNO', 'AMBOS', 'TODOS'];
        if (!in_array($modulo, $modulosValidos)) {
            $errores[] = "El módulo seleccionado no es válido.";
        }

        if (empty($errores) && TipoAyuda::existeCodigo($codigo, $id)) {
            $errores[] = "El código '{$codigo}' ya está registrado.";
        }

        if (!empty($errores)) {
            $tipo = [
                'id_tipo_comunicacion' => $id,
                'codigo' => $codigo,
                'nombre' => $nombre,
                'modulo_aplicable' => $modulo,
                'activo' => $activo
            ];
            require __DIR__ . '/../views/layouts/header.php';
            require __DIR__ . '/../views/tipos_ayuda/form.php';
            require __DIR__ . '/../views/layouts/footer.php';
            return;
        }

        if ($id) {
            TipoAyuda::actualizar($id, $codigo, $nombre, $modulo, $activo);
            header("Location: tipos_ayuda.php?msg=" . urlencode("Tipo de ayuda actualizado correctamente."));
            exit;
        }

        TipoAyuda::crear($codigo, $nombre, $modulo, $activo);
        header("Location: tipos_ayuda.php?msg=" . urlencode("Tipo de ayuda creado con éxito."));
        exit;
    }

    public function eliminar() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : null);

        if (!$id) {
            header("Location: tipos_ayuda.php?err=" . urlencode("Identificador inválido."));
            exit;
        }

        $tipo = TipoAyuda::obtenerPorId($id);
        if ($tipo) {
            TipoAyuda::eliminar($id);
            header("Location: tipos_ayuda.php?msg=" . urlencode("Tipo de ayuda eliminado exitosamente."));
            exit;
        }

        header("Location: tipos_ayuda.php?err=" . urlencode("No se encontró el registro a eliminar."));
        exit;
    }
}
