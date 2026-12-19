<?php
require_once __DIR__ . '/config/auth.php';
requerirPermiso('tipos_ayuda');

require_once __DIR__ . '/controllers/TipoAyudaController.php';

$controller = new TipoAyudaController();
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
