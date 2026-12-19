<?php
require_once __DIR__ . '/../models/Institucion.php';

class InstitucionController {
    public function index() {
        $busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
        $instituciones = Institucion::obtenerTodos($busqueda);
        $mensaje = $_GET['msg'] ?? null;
        $error = $_GET['err'] ?? null;

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/instituciones/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function form() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $institucion = null;
        $errores = [];

        if ($id) {
            $institucion = Institucion::obtenerPorId($id);
            if (!$institucion) {
                header("Location: instituciones.php?err=" . urlencode("La institución solicitada no existe."));
                exit;
            }
        } else {
            $institucion = [
                'tipo_institucion' => 'INTERNO',
                'id_estado_institucion' => 1
            ];
        }

        $estados = Institucion::obtenerEstados();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/instituciones/form.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: instituciones.php");
            exit;
        }

        $id = !empty($_POST['id_institucion']) ? (int)$_POST['id_institucion'] : null;
        $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
        $nombre = trim($_POST['nombre'] ?? '');
        $tipo = trim($_POST['tipo_institucion'] ?? 'INTERNO');
        $responsable = trim($_POST['responsable_contacto'] ?? '');
        $idEstado = (int)($_POST['id_estado_institucion'] ?? 1);

        $errores = [];

        if (strlen($codigo) < 2 || strlen($codigo) > 30) {
            $errores[] = "El código debe tener entre 2 y 30 caracteres.";
        }

        if (strlen($nombre) < 3 || strlen($nombre) > 150) {
            $errores[] = "El nombre debe tener entre 3 y 150 caracteres.";
        }

        if (!in_array($tipo, ['INTERNO', 'EXTERNO'])) {
            $errores[] = "El tipo de institución seleccionado no es válido.";
        }

        if ($idEstado <= 0) {
            $errores[] = "Debe seleccionar un estado válido.";
        }

        if (empty($errores) && Institucion::existeCodigo($codigo, $id)) {
            $errores[] = "El código '{$codigo}' ya se encuentra registrado.";
        }

        $datos = [
            'codigo' => $codigo,
            'nombre' => $nombre,
            'tipo_institucion' => $tipo,
            'responsable_contacto' => $responsable,
            'id_estado_institucion' => $idEstado,
            'usuario_id' => $_SESSION['usuario']['id_usuario'] ?? null
        ];

        if (!empty($errores)) {
            $institucion = ['id_institucion' => $id] + $datos;
            $estados = Institucion::obtenerEstados();

            require __DIR__ . '/../views/layouts/header.php';
            require __DIR__ . '/../views/instituciones/form.php';
            require __DIR__ . '/../views/layouts/footer.php';
            return;
        }

        if ($id) {
            Institucion::actualizar($id, $datos);
            header("Location: instituciones.php?msg=" . urlencode("Institución actualizada correctamente."));
            exit;
        }

        Institucion::crear($datos);
        header("Location: instituciones.php?msg=" . urlencode("Institución registrada con éxito."));
        exit;
    }

    public function eliminar() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : null);

        if (!$id) {
            header("Location: instituciones.php?err=" . urlencode("Identificador inválido."));
            exit;
        }

        $institucion = Institucion::obtenerPorId($id);
        if ($institucion) {
            $usuarioId = $_SESSION['usuario']['id_usuario'] ?? null;
            Institucion::eliminar($id, $usuarioId);
            header("Location: instituciones.php?msg=" . urlencode("Institución eliminada exitosamente."));
            exit;
        }

        header("Location: instituciones.php?err=" . urlencode("No se encontró la institución a eliminar."));
        exit;
    }
}
