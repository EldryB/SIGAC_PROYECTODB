<?php
require_once __DIR__ . '/config/auth.php';
requerirPermiso('comunicaciones_internas');

require_once __DIR__ . '/controllers/ComunicacionInternaController.php';

$controller = new ComunicacionInternaController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'crear':
    case 'editar':
        $controller->form();
        break;
    case 'guardar':
        $controller->guardar();
        break;
    case 'eliminar':
        $controller->eliminar();
        break;
    default:
        $controller->index();
        break;
}
