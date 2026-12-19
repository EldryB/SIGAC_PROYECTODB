<?php
require_once __DIR__ . '/../models/AyudaSocial.php';

class AyudaSocialController {
    public function index() {
        $busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
        $ayudas = AyudaSocial::obtenerTodos($busqueda);
        $mensaje = $_GET['msg'] ?? null;
        $error = $_GET['err'] ?? null;

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/ayudas_sociales/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function form() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $ayuda = null;
        $errores = [];

        if ($id) {
            $ayuda = AyudaSocial::obtenerPorId($id);
            if (!$ayuda) {
                header("Location: ayudas_sociales.php?err=" . urlencode("La ayuda solicitada no existe."));
                exit;
            }
        } else {
            $ayuda = [
                'codigo_solicitud' => AyudaSocial::generarSiguienteCodigo(),
                'fecha_solicitud' => date('Y-m-d'),
                'id_estado' => 1,
                'id_prioridad' => 2,
                'monto_solicitado_bs' => '0.00',
                'monto_solicitado_usd' => '0.00',
                'monto_aprobado_bs' => '0.00',
                'monto_aprobado_usd' => '0.00'
            ];
        }

        $solicitantes = AyudaSocial::obtenerSolicitantes();
        $departamentos = AyudaSocial::obtenerDepartamentos();
        $tipos = AyudaSocial::obtenerTiposAyuda();
        $prioridades = AyudaSocial::obtenerPrioridades();
        $estados = AyudaSocial::obtenerEstados();
        $historial = $id ? AyudaSocial::obtenerHistorial($id) : [];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/ayudas_sociales/form.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ayudas_sociales.php");
            exit;
        }

        $id = !empty($_POST['id_ayuda']) ? (int)$_POST['id_ayuda'] : null;
        $codigo = strtoupper(trim($_POST['codigo_solicitud'] ?? ''));
        $idSolicitante = (int)($_POST['id_solicitante'] ?? 0);
        $idDepartamento = (int)($_POST['id_departamento_ejecutor'] ?? 0);
        $idTipo = (int)($_POST['id_tipo_comunicacion'] ?? 0);
        $idPrioridad = (int)($_POST['id_prioridad'] ?? 0);
        $idEstado = (int)($_POST['id_estado'] ?? 1);
        $asunto = trim($_POST['asunto'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $fechaSolicitud = trim($_POST['fecha_solicitud'] ?? '');
        $montoSolBs = (float)($_POST['monto_solicitado_bs'] ?? 0);
        $montoSolUsd = (float)($_POST['monto_solicitado_usd'] ?? 0);
        $montoAprBs = (float)($_POST['monto_aprobado_bs'] ?? 0);
        $montoAprUsd = (float)($_POST['monto_aprobado_usd'] ?? 0);

        $errores = [];

        if (strlen($codigo) < 2 || strlen($codigo) > 50) {
            $errores[] = "El código de solicitud debe tener entre 2 y 50 caracteres.";
        }

        if ($idSolicitante <= 0) {
            $errores[] = "Debe seleccionar un solicitante.";
        }

        if ($idDepartamento <= 0) {
            $errores[] = "Debe seleccionar un departamento ejecutor.";
        }

        if ($idTipo <= 0) {
            $errores[] = "Debe seleccionar un tipo de ayuda.";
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
            $errores[] = "La descripción de la solicitud es obligatoria.";
        }

        if (empty($fechaSolicitud)) {
            $errores[] = "La fecha de solicitud es obligatoria.";
        }

        if ($montoSolBs < 0 || $montoSolUsd < 0 || $montoAprBs < 0 || $montoAprUsd < 0) {
            $errores[] = "Los montos no pueden ser negativos.";
        }

        if (empty($errores) && AyudaSocial::existeCodigo($codigo, $id)) {
            $errores[] = "El código '{$codigo}' ya se encuentra registrado.";
        }

        $datos = [
            'codigo_solicitud' => $codigo,
            'id_solicitante' => $idSolicitante,
            'id_departamento_ejecutor' => $idDepartamento,
            'id_tipo_comunicacion' => $idTipo,
            'id_prioridad' => $idPrioridad,
            'id_estado' => $idEstado,
            'asunto' => $asunto,
            'descripcion' => $descripcion,
            'monto_solicitado_bs' => number_format($montoSolBs, 2, '.', ''),
            'monto_solicitado_usd' => number_format($montoSolUsd, 2, '.', ''),
            'monto_aprobado_bs' => number_format($montoAprBs, 2, '.', ''),
            'monto_aprobado_usd' => number_format($montoAprUsd, 2, '.', ''),
            'fecha_solicitud' => $fechaSolicitud,
            'usuario_id' => $_SESSION['usuario']['id_usuario'] ?? null
        ];

        if (!empty($errores)) {
            $ayuda = ['id_ayuda' => $id] + $datos;
            $solicitantes = AyudaSocial::obtenerSolicitantes();
            $departamentos = AyudaSocial::obtenerDepartamentos();
            $tipos = AyudaSocial::obtenerTiposAyuda();
            $prioridades = AyudaSocial::obtenerPrioridades();
            $estados = AyudaSocial::obtenerEstados();
            $historial = $id ? AyudaSocial::obtenerHistorial($id) : [];

            require __DIR__ . '/../views/layouts/header.php';
            require __DIR__ . '/../views/ayudas_sociales/form.php';
            require __DIR__ . '/../views/layouts/footer.php';
            return;
        }

        if ($id) {
            $anterior = AyudaSocial::obtenerPorId($id);
            $estadoAnterior = $anterior ? $anterior['id_estado'] : null;
            AyudaSocial::actualizar($id, $datos, $estadoAnterior);
            header("Location: ayudas_sociales.php?msg=" . urlencode("Ayuda social actualizada correctamente."));
            exit;
        }

        AyudaSocial::crear($datos);
        header("Location: ayudas_sociales.php?msg=" . urlencode("Ayuda social registrada con éxito."));
        exit;
    }

    public function eliminar() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : null);

        if (!$id) {
            header("Location: ayudas_sociales.php?err=" . urlencode("Identificador inválido."));
            exit;
        }

        $ayuda = AyudaSocial::obtenerPorId($id);
        if ($ayuda) {
            $usuarioId = $_SESSION['usuario']['id_usuario'] ?? null;
            AyudaSocial::eliminar($id, $usuarioId);
            header("Location: ayudas_sociales.php?msg=" . urlencode("Ayuda social eliminada exitosamente."));
            exit;
        }

        header("Location: ayudas_sociales.php?err=" . urlencode("No se encontró el registro a eliminar."));
        exit;
    }
}
