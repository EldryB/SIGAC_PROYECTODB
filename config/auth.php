<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function usuarioAutenticado() {
    return isset($_SESSION['usuario']) && !empty($_SESSION['usuario']['id_rol']);
}

function requerirAutenticacion() {
    if (!usuarioAutenticado()) {
        header("Location: login.php");
        exit;
    }
}

// Mapa de permisos según id_rol en la tabla roles: Supervisor(2), Operador(3), Gestor(4)
function obtenerPermisosRol($idRol) {
    $mapaPermisos = [
        2 => ['logs'],
        3 => ['tipos_ayuda', 'ayudas_sociales', 'comunicaciones_internas', 'comunicaciones_externas'],
        4 => ['solicitantes']
    ];
    return $mapaPermisos[(int)$idRol] ?? [];
}

function tienePermiso($modulo) {
    if (!usuarioAutenticado()) {
        return false;
    }

    $idRol = (int)$_SESSION['usuario']['id_rol'];

    // El rol Administrador tiene acceso completo sin restricciones
    if ($idRol === 1) {
        return true;
    }

    return in_array($modulo, obtenerPermisosRol($idRol), true);
}

function requerirPermiso($modulo) {
    requerirAutenticacion();
    if (!tienePermiso($modulo)) {
        header("Location: index.php?err=" . urlencode("No tiene permisos para acceder al módulo solicitado."));
        exit;
    }
}
