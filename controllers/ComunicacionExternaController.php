<?php
require_once __DIR__ . '/../models/ComunicacionExterna.php';

class ComunicacionExternaController {
    public function index() {
        $busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
        $comunicaciones = ComunicacionExterna::obtenerTodos($busqueda);
        $mensaje = $_GET['msg'] ?? null;
        $error = $_GET['err'] ?? null;

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/comunicaciones_externas/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function form() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $comunicacion = null;
        $errores = [];

        if ($id) {
            $comunicacion = ComunicacionExterna::obtenerPorId($id);
            if (!$comunicacion) {
                header("Location: comunicaciones_externas.php?err=" . urlencode("La comunicación solicitada no existe."));
                exit;
            }
        } else {
            $comunicacion = [
                'nro_oficio' => ComunicacionExterna::generarSiguienteOficio(),
                'tipo_direccion' => 'ENTRANTE',
                'fecha_documento' => date('Y-m-d'),
                'id_estado' => 1,
                'id_prioridad' => 2
            ];
        }

        $institucionesExternas = ComunicacionExterna::obtenerInstitucionesExternas();
        $departamentosInternos = ComunicacionExterna::obtenerDepartamentosInternos();
        $tipos = ComunicacionExterna::obtenerTipos();
        $prioridades = ComunicacionExterna::obtenerPrioridades();
        $estados = ComunicacionExterna::obtenerEstados();
        $historial = $id ? ComunicacionExterna::obtenerHistorial($id) : [];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/comunicaciones_externas/form.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: comunicaciones_externas.php");
            exit;
        }

        $id = !empty($_POST['id_comunicacion_externa']) ? (int)$_POST['id_comunicacion_externa'] : null;
        $nroOficio = strtoupper(trim($_POST['nro_oficio'] ?? ''));
        $tipoDireccion = trim($_POST['tipo_direccion'] ?? 'ENTRANTE');
        $idInstitucionExterna = (int)($_POST['id_institucion_externa'] ?? 0);
        $idDepartamentoInterno = (int)($_POST['id_departamento_interno'] ?? 0);
        $idTipo = (int)($_POST['id_tipo_comunicacion'] ?? 0);
        $idPrioridad = (int)($_POST['id_prioridad'] ?? 0);
        $idEstado = (int)($_POST['id_estado'] ?? 1);
        $asunto = trim($_POST['asunto'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $fechaDocumento = trim($_POST['fecha_documento'] ?? '');
        $personaContacto = trim($_POST['persona_contacto'] ?? '');
        $telefonoContacto = trim($_POST['telefono_contacto'] ?? '');

        $errores = [];

        if (strlen($nroOficio) < 2 || strlen($nroOficio) > 50) {
            $errores[] = "El número de oficio debe tener entre 2 y 50 caracteres.";
        }

        if (!in_array($tipoDireccion, ['ENTRANTE', 'SALIENTE'])) {
            $errores[] = "La dirección seleccionada no es válida.";
        }

        if ($idInstitucionExterna <= 0) {
            $errores[] = "Debe seleccionar una institución externa.";
        }

        if ($idDepartamentoInterno <= 0) {
            $errores[] = "Debe seleccionar un departamento interno.";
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

        $datos = [
            'nro_oficio' => $nroOficio,
            'tipo_direccion' => $tipoDireccion,
            'id_institucion_externa' => $idInstitucionExterna,
            'id_departamento_interno' => $idDepartamentoInterno,
            'id_tipo_comunicacion' => $idTipo,
            'id_prioridad' => $idPrioridad,
            'id_estado' => $idEstado,
            'asunto' => $asunto,
            'descripcion' => $descripcion,
            'fecha_documento' => $fechaDocumento,
            'persona_contacto' => $personaContacto,
            'telefono_contacto' => $telefonoContacto,
            'usuario_id' => $_SESSION['usuario']['id_usuario'] ?? null
        ];

        if (!empty($errores)) {
            $comunicacion = ['id_comunicacion_externa' => $id] + $datos;
            $institucionesExternas = ComunicacionExterna::obtenerInstitucionesExternas();
            $departamentosInternos = ComunicacionExterna::obtenerDepartamentosInternos();
            $tipos = ComunicacionExterna::obtenerTipos();
            $prioridades = ComunicacionExterna::obtenerPrioridades();
            $estados = ComunicacionExterna::obtenerEstados();
            $historial = $id ? ComunicacionExterna::obtenerHistorial($id) : [];

            require __DIR__ . '/../views/layouts/header.php';
            require __DIR__ . '/../views/comunicaciones_externas/form.php';
            require __DIR__ . '/../views/layouts/footer.php';
            return;
        }

        if ($id) {
            $anterior = ComunicacionExterna::obtenerPorId($id);
            $estadoAnterior = $anterior ? $anterior['id_estado'] : null;
            ComunicacionExterna::actualizar($id, $datos, $estadoAnterior);
            header("Location: comunicaciones_externas.php?msg=" . urlencode("Comunicación externa actualizada correctamente."));
            exit;
        }

        ComunicacionExterna::crear($datos);
        header("Location: comunicaciones_externas.php?msg=" . urlencode("Comunicación externa registrada con éxito."));
        exit;
    }

    public function eliminar() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : null);

        if (!$id) {
            header("Location: comunicaciones_externas.php?err=" . urlencode("Identificador inválido."));
            exit;
        }

        $comunicacion = ComunicacionExterna::obtenerPorId($id);
        if ($comunicacion) {
            $usuarioId = $_SESSION['usuario']['id_usuario'] ?? null;
            ComunicacionExterna::eliminar($id, $usuarioId);
            header("Location: comunicaciones_externas.php?msg=" . urlencode("Comunicación externa eliminada exitosamente."));
            exit;
        }

        header("Location: comunicaciones_externas.php?err=" . urlencode("No se encontró el registro a eliminar."));
        exit;
    }
}
