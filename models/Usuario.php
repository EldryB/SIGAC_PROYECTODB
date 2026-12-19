<?php
require_once __DIR__ . '/../config/database.php';

class Usuario {
    public static function autenticar($correo, $password) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("CALL sp_autenticar_usuario(?)");
        $stmt->execute([$correo]);
        $user = $stmt->fetch();

        // Liberamos el cursor del procedimiento para no bloquear consultas posteriores en PDO
        $stmt->closeCursor();

        if (
            $user &&
            !empty($user['id_rol']) &&
            $user['estado_codigo'] === 'ACTIVO' &&
            password_verify($password, $user['password_hash'])
        ) {
            unset($user['password_hash']);
            return $user;
        }

        return false;
    }

    public static function obtenerTodos($busqueda = '') {
        $pdo = Database::getConnection();
        $sql = "
            SELECT u.id_usuario,
                   u.cedula,
                   u.nombres,
                   u.apellidos,
                   r.nombre AS rol_nombre,
                   eu.codigo AS estado_codigo,
                   eu.nombre AS estado_nombre,
                   c.correo
            FROM usuarios u
            INNER JOIN roles r ON u.id_rol = r.id_rol
            INNER JOIN estados_usuarios eu ON u.id_estado_usuario = eu.id_estado_usuario
            LEFT JOIN usuario_correos c ON u.id_usuario = c.id_usuario AND c.es_principal = 1 AND c.deleted_at IS NULL
            WHERE u.deleted_at IS NULL
        ";
        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND (u.nombres LIKE ? OR u.apellidos LIKE ? OR u.cedula LIKE ? OR c.correo LIKE ? OR r.nombre LIKE ?)";
            $termino = "%{$busqueda}%";
            $params = [$termino, $termino, $termino, $termino, $termino];
        }

        $sql .= " ORDER BY u.id_usuario ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function obtenerPorId($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT u.id_usuario,
                   u.cedula,
                   u.nombres,
                   u.apellidos,
                   r.nombre AS rol_nombre,
                   eu.nombre AS estado_nombre,
                   c.correo
            FROM usuarios u
            INNER JOIN roles r ON u.id_rol = r.id_rol
            INNER JOIN estados_usuarios eu ON u.id_estado_usuario = eu.id_estado_usuario
            LEFT JOIN usuario_correos c ON u.id_usuario = c.id_usuario AND c.es_principal = 1 AND c.deleted_at IS NULL
            WHERE u.id_usuario = ? AND u.deleted_at IS NULL
            LIMIT 1
        ");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public static function cambiarPassword($idUsuario, $nuevaPassword, $adminId = null) {
        $pdo = Database::getConnection();
        $hash = password_hash($nuevaPassword, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("
            UPDATE usuarios
            SET password_hash = ?, updated_by = ?
            WHERE id_usuario = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$hash, $adminId, (int)$idUsuario]);
    }
}
