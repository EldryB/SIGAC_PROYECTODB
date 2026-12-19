<?php
require_once __DIR__ . '/../models/Solicitante.php';

class SolicitanteController {
    public function index() {
        $busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
        $solicitantes = Solicitante::obtenerTodos($busqueda);
        $mensaje = $_GET['msg'] ?? null;
        $error = $_GET['err'] ?? null;

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/solicitantes/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function form() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $solicitante = null;
        $errores = [];

        if ($id) {
            $solicitante = Solicitante::obtenerPorId($id);
            if (!$solicitante) {
                header("Location: solicitantes.php?err=" . urlencode("El solicitante requerido no existe."));
                exit;
            }
        }

        $tipos = Solicitante::obtenerTipos();
        $estados = Solicitante::obtenerEstados();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/solicitantes/form.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: solicitantes.php");
            exit;
        }

        $id = !empty($_POST['id_solicitante']) ? (int)$_POST['id_solicitante'] : null;
        $cedulaRif = strtoupper(trim($_POST['cedula_rif'] ?? ''));
        $idTipo = (int)($_POST['id_tipo_solicitante'] ?? 0);
        $idEstado = (int)($_POST['id_estado_solicitante'] ?? 1);
        $nombres = trim($_POST['nombres'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $personaContacto = trim($_POST['persona_contacto'] ?? '');
        $fechaNacimiento = trim($_POST['fecha_nacimiento'] ?? '');
        // Limpiamos guiones y espacios para cumplir la restricción numérica de MySQL
        $telefono = preg_replace('/[\s\-]/', '', trim($_POST['telefono'] ?? ''));
        $correo = trim($_POST['correo'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');

        $errores = [];

        if (strlen($cedulaRif) < 5 || strlen($cedulaRif) > 30) {
            $errores[] = "La Cédula / RIF debe tener entre 5 y 30 caracteres.";
        }

        if (strlen($nombres) < 2 || strlen($nombres) > 100) {
            $errores[] = "El nombre o razón social debe tener entre 2 y 100 caracteres.";
        }

        if ($idTipo <= 0) {
            $errores[] = "Debe seleccionar un tipo de solicitante válido.";
        }

        if ($idEstado <= 0) {
            $errores[] = "Debe seleccionar un estado válido.";
        }

        if (!empty($telefono) && !preg_match('/^[+]?[0-9]{7,20}$/', $telefono)) {
            $errores[] = "El teléfono debe contener entre 7 y 20 dígitos numéricos.";
        }

        if (!empty($correo) && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El formato del correo electrónico no es válido.";
        }

        if (!empty($direccion) && strlen($direccion) < 5) {
            $errores[] = "La dirección debe tener al menos 5 caracteres.";
        }

        if (empty($errores) && Solicitante::existeCedula($cedulaRif, $id)) {
            $errores[] = "La Cédula / RIF '{$cedulaRif}' ya se encuentra registrada.";
        }

        $datos = [
            'id_tipo_solicitante' => $idTipo,
            'id_estado_solicitante' => $idEstado,
            'cedula_rif' => $cedulaRif,
            'nombres' => $nombres,
            'apellidos' => $apellidos,
            'persona_contacto' => $personaContacto,
            'fecha_nacimiento' => $fechaNacimiento,
            'telefono' => $telefono,
            'correo' => $correo,
            'direccion' => $direccion,
            'usuario_id' => $_SESSION['usuario']['id_usuario'] ?? null
        ];

        if (!empty($errores)) {
            $solicitante = ['id_solicitante' => $id] + $datos;
            $tipos = Solicitante::obtenerTipos();
            $estados = Solicitante::obtenerEstados();

            require __DIR__ . '/../views/layouts/header.php';
            require __DIR__ . '/../views/solicitantes/form.php';
            require __DIR__ . '/../views/layouts/footer.php';
            return;
        }

        if ($id) {
            Solicitante::actualizar($id, $datos);
            header("Location: solicitantes.php?msg=" . urlencode("Solicitante actualizado correctamente."));
            exit;
        }

        Solicitante::crear($datos);
        header("Location: solicitantes.php?msg=" . urlencode("Solicitante registrado con éxito."));
        exit;
    }

    public function eliminar() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : null);

        if (!$id) {
            header("Location: solicitantes.php?err=" . urlencode("Identificador inválido."));
            exit;
        }

        $solicitante = Solicitante::obtenerPorId($id);
        if ($solicitante) {
            $usuarioId = $_SESSION['usuario']['id_usuario'] ?? null;
            Solicitante::eliminar($id, $usuarioId);
            header("Location: solicitantes.php?msg=" . urlencode("Solicitante eliminado exitosamente."));
            exit;
        }

        header("Location: solicitantes.php?err=" . urlencode("No se encontró el solicitante a eliminar."));
        exit;
    }
}
