<?php
require_once __DIR__ . '/config/auth.php';
requerirPermiso('usuarios');

require_once __DIR__ . '/controllers/UsuarioController.php';

$controller = new UsuarioController();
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
    case 'cambiar_password':
        $controller->cambiarPassword();
        break;
    case 'guardar_password':
        $controller->guardarPassword();
        break;
    default:
        $controller->index();
        break;
}
