<?php
require_once __DIR__ . '/config/auth.php';
requerirPermiso('ayudas_sociales');

require_once __DIR__ . '/controllers/AyudaSocialController.php';

$controller = new AyudaSocialController();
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
