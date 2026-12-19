<?php
require_once __DIR__ . '/config/auth.php';
requerirPermiso('instituciones');

require_once __DIR__ . '/controllers/InstitucionController.php';

$controller = new InstitucionController();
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
