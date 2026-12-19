<?php
require_once __DIR__ . '/../models/ComunicacionInterna.php';

class ComunicacionInternaController {
    public function index() {
        $busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
        $comunicaciones = ComunicacionInterna::obtenerTodos($busqueda);
        $mensaje = $_GET['msg'] ?? null;
        $error = $_GET['err'] ?? null;

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/comunicaciones_internas/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function form() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $comunicacion = null;
        $errores = [];

        if ($id) {
            $comunicacion = ComunicacionInterna::obtenerPorId($id);
            if (!$comunicacion) {
                header("Location: comunicaciones_internas.php?err=" . urlencode("La comunicación solicitada no existe."));
                exit;
            }
        } else {
            $comunicacion = [
                'nro_oficio' => ComunicacionInterna::generarSiguienteOficio(),
                'fecha_documento' => date('Y-m-d'),
                'id_estado' => 1,
                'id_prioridad' => 2
            ];
        }

        $dependencias = ComunicacionInterna::obtenerDependencias();
        $tipos = ComunicacionInterna::obtenerTipos();
        $prioridades = ComunicacionInterna::obtenerPrioridades();
        $estados = ComunicacionInterna::obtenerEstados();
        $historial = $id ? ComunicacionInterna::obtenerHistorial($id) : [];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/comunicaciones_internas/form.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: comunicaciones_internas.php");
            exit;
        }

        $id = !empty($_POST['id_comunicacion_interna']) ? (int)$_POST['id_comunicacion_interna'] : null;
        $nroOficio = strtoupper(trim($_POST['nro_oficio'] ?? ''));
        $idEmisor = (int)($_POST['id_emisor'] ?? 0);
        $idReceptor = (int)($_POST['id_receptor'] ?? 0);
        $idTipo = (int)($_POST['id_tipo_comunicacion'] ?? 0);
        $idPrioridad = (int)($_POST['id_prioridad'] ?? 0);
        $idEstado = (int)($_POST['id_estado'] ?? 1);
        $asunto = trim($_POST['asunto'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $fechaDocumento = trim($_POST['fecha_documento'] ?? '');

        $errores = [];

        if (strlen($nroOficio) < 2 || strlen($nroOficio) > 50) {
            $errores[] = "El número de oficio debe tener entre 2 y 50 caracteres.";
        }

        if ($idEmisor <= 0 || $idReceptor <= 0) {
            $errores[] = "Debe seleccionar la dependencia emisora y la receptora.";
        } elseif ($idEmisor === $idReceptor) {
            $errores[] = "La dependencia emisora y la receptora deben ser distintas.";
        }

        if ($idTipo <= 0) {
            $errores[] = "Debe seleccionar un tipo de comunicación.";
        }

        if ($idPrioridad <= 0) {
            $errores[] = "Debe seleccionar una prioridad.";
        }

        if ($idEstado <= 0) {
            $errores[] = "Debe seleccionar un estado.";
        }

        if (strlen($asunto) < 3 || strlen($asunto) > 255) {
            $errores[] = "El asunto debe tener entre 3 y 255 caracteres.";
        }

        if (empty($descripcion)) {
            $errores[] = "La descripción es obligatoria.";
        }

        if (empty($fechaDocumento)) {
            $errores[] = "La fecha del documento es obligatoria.";
        }

        if (empty($errores) && ComunicacionInterna::existeOficio($nroOficio, $id)) {
            $errores[] = "El número de oficio '{$nroOficio}' ya existe.";
        }

        $datos = [
            'nro_oficio' => $nroOficio,
            'id_emisor' => $idEmisor,
            'id_receptor' => $idReceptor,
            'id_tipo_comunicacion' => $idTipo,
            'id_prioridad' => $idPrioridad,
            'id_estado' => $idEstado,
            'asunto' => $asunto,
            'descripcion' => $descripcion,
            'fecha_documento' => $fechaDocumento,
            'usuario_id' => $_SESSION['usuario']['id_usuario'] ?? null
        ];

        if (!empty($errores)) {
            $comunicacion = ['id_comunicacion_interna' => $id] + $datos;
            $dependencias = ComunicacionInterna::obtenerDependencias();
            $tipos = ComunicacionInterna::obtenerTipos();
            $prioridades = ComunicacionInterna::obtenerPrioridades();
            $estados = ComunicacionInterna::obtenerEstados();
            $historial = $id ? ComunicacionInterna::obtenerHistorial($id) : [];

            require __DIR__ . '/../views/layouts/header.php';
            require __DIR__ . '/../views/comunicaciones_internas/form.php';
            require __DIR__ . '/../views/layouts/footer.php';
            return;
        }

        if ($id) {
            $anterior = ComunicacionInterna::obtenerPorId($id);
            $estadoAnterior = $anterior ? $anterior['id_estado'] : null;
            ComunicacionInterna::actualizar($id, $datos, $estadoAnterior);
            header("Location: comunicaciones_internas.php?msg=" . urlencode("Comunicación interna actualizada correctamente."));
            exit;
        }

        ComunicacionInterna::crear($datos);
        header("Location: comunicaciones_internas.php?msg=" . urlencode("Comunicación interna registrada con éxito."));
        exit;
    }

    public function eliminar() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : null);

        if (!$id) {
            header("Location: comunicaciones_internas.php?err=" . urlencode("Identificador inválido."));
            exit;
        }

        $comunicacion = ComunicacionInterna::obtenerPorId($id);
        if ($comunicacion) {
            $usuarioId = $_SESSION['usuario']['id_usuario'] ?? null;
            ComunicacionInterna::eliminar($id, $usuarioId);
            header("Location: comunicaciones_internas.php?msg=" . urlencode("Comunicación interna eliminada exitosamente."));
            exit;
        }

        header("Location: comunicaciones_internas.php?err=" . urlencode("No se encontró el registro a eliminar."));
        exit;
    }
}
