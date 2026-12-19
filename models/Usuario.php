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
                   u.id_rol,
                   u.id_estado_usuario,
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
                   u.id_rol,
                   u.id_estado_usuario,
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

    public static function obtenerRoles() {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id_rol, nombre FROM roles WHERE activo = 1 ORDER BY id_rol ASC")->fetchAll();
    }

    public static function obtenerEstados() {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id_estado_usuario, nombre FROM estados_usuarios WHERE activo = 1 ORDER BY id_estado_usuario ASC")->fetchAll();
    }

    public static function existeCedula($cedula, $idExcluir = null) {
        $pdo = Database::getConnection();
        // La cédula es única en toda la tabla, incluyendo registros con baja lógica
        $sql = "SELECT COUNT(*) FROM usuarios WHERE cedula = ?";
        $params = [$cedula];

        if ($idExcluir) {
            $sql .= " AND id_usuario <> ?";
            $params[] = (int)$idExcluir;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function existeCorreo($correo, $idExcluir = null) {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM usuario_correos WHERE correo = ? AND deleted_at IS NULL";
        $params = [$correo];

        if ($idExcluir) {
            $sql .= " AND id_usuario <> ?";
            $params[] = (int)$idExcluir;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function crear($datos) {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            // Generamos un username interno único ya que la columna es obligatoria en MySQL
            $base = preg_replace('/[^a-z0-9]/', '', strtolower(strstr($datos['correo'], '@', true) ?: $datos['cedula']));
            if (strlen($base) < 3) {
                $base = 'usr' . $base;
            }
            $username = substr($base, 0, 35) . '_' . substr(bin2hex(random_bytes(3)), 0, 6);
            $hash = password_hash($datos['password'], PASSWORD_BCRYPT);

            $stmt = $pdo->prepare("
                INSERT INTO usuarios (
                    id_rol,
                    id_estado_usuario,
                    cedula,
                    nombres,
                    apellidos,
                    username,
                    password_hash,
                    created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                (int)$datos['id_rol'],
                (int)$datos['id_estado_usuario'],
                $datos['cedula'],
                $datos['nombres'],
                $datos['apellidos'],
                $username,
                $hash,
                $datos['admin_id']
            ]);

            $idUsuario = (int)$pdo->lastInsertId();

            $stmtCorreo = $pdo->prepare("
                INSERT INTO usuario_correos (id_usuario, correo, es_principal, created_by)
                VALUES (?, ?, 1, ?)
            ");
            $stmtCorreo->execute([$idUsuario, $datos['correo'], $datos['admin_id']]);

            $pdo->commit();
            return $idUsuario;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function actualizar($id, $datos) {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                UPDATE usuarios
                SET id_rol = ?,
                    id_estado_usuario = ?,
                    cedula = ?,
                    nombres = ?,
                    apellidos = ?,
                    updated_by = ?
                WHERE id_usuario = ? AND deleted_at IS NULL
            ");
            $stmt->execute([
                (int)$datos['id_rol'],
                (int)$datos['id_estado_usuario'],
                $datos['cedula'],
                $datos['nombres'],
                $datos['apellidos'],
                $datos['admin_id'],
                (int)$id
            ]);

            $stmtBuscar = $pdo->prepare("
                SELECT id_usuario_correo
                FROM usuario_correos
                WHERE id_usuario = ? AND es_principal = 1 AND deleted_at IS NULL
                LIMIT 1
            ");
            $stmtBuscar->execute([(int)$id]);
            $idCorreo = $stmtBuscar->fetchColumn();

            if ($idCorreo) {
                $stmtUpd = $pdo->prepare("UPDATE usuario_correos SET correo = ?, updated_by = ? WHERE id_usuario_correo = ?");
                $stmtUpd->execute([$datos['correo'], $datos['admin_id'], (int)$idCorreo]);
            } else {
                $stmtIns = $pdo->prepare("INSERT INTO usuario_correos (id_usuario, correo, es_principal, created_by) VALUES (?, ?, 1, ?)");
                $stmtIns->execute([(int)$id, $datos['correo'], $datos['admin_id']]);
            }

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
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

    public static function eliminar($idUsuario, $adminId = null) {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                UPDATE usuarios
                SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ?, id_estado_usuario = 2
                WHERE id_usuario = ? AND deleted_at IS NULL
            ");
            $stmt->execute([$adminId, (int)$idUsuario]);

            $stmtCorreo = $pdo->prepare("
                UPDATE usuario_correos
                SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ?
                WHERE id_usuario = ? AND deleted_at IS NULL
            ");
            $stmtCorreo->execute([$adminId, (int)$idUsuario]);

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
