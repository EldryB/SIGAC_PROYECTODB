<?php
require_once __DIR__ . '/../config/database.php';

class Institucion {
    public static function obtenerTodos($busqueda = '') {
        $pdo = Database::getConnection();
        $sql = "
            SELECT i.*,
                   ei.codigo AS estado_codigo,
                   ei.nombre AS estado_nombre
            FROM instituciones i
            INNER JOIN estados_instituciones ei ON i.id_estado_institucion = ei.id_estado_institucion
            WHERE i.deleted_at IS NULL
        ";
        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND (i.codigo LIKE ? OR i.nombre LIKE ? OR i.responsable_contacto LIKE ?)";
            $termino = "%{$busqueda}%";
            $params = [$termino, $termino, $termino];
        }

        $sql .= " ORDER BY i.id_institucion DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function obtenerPorId($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM instituciones WHERE id_institucion = ? AND deleted_at IS NULL");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public static function obtenerEstados() {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id_estado_institucion, nombre FROM estados_instituciones WHERE activo = 1 ORDER BY id_estado_institucion ASC")->fetchAll();
    }

    public static function existeCodigo($codigo, $idExcluir = null) {
        $pdo = Database::getConnection();
        // El código es único en toda la tabla, incluyendo registros con baja lógica
        $sql = "SELECT COUNT(*) FROM instituciones WHERE codigo = ?";
        $params = [$codigo];

        if ($idExcluir) {
            $sql .= " AND id_institucion <> ?";
            $params[] = (int)$idExcluir;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function crear($datos) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO instituciones (
                codigo,
                nombre,
                tipo_institucion,
                responsable_contacto,
                id_estado_institucion,
                created_by
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $datos['codigo'],
            $datos['nombre'],
            $datos['tipo_institucion'],
            $datos['responsable_contacto'] !== '' ? $datos['responsable_contacto'] : null,
            (int)$datos['id_estado_institucion'],
            $datos['usuario_id']
        ]);
        return (int)$pdo->lastInsertId();
    }

    public static function actualizar($id, $datos) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE instituciones
            SET codigo = ?,
                nombre = ?,
                tipo_institucion = ?,
                responsable_contacto = ?,
                id_estado_institucion = ?,
                updated_by = ?
            WHERE id_institucion = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([
            $datos['codigo'],
            $datos['nombre'],
            $datos['tipo_institucion'],
            $datos['responsable_contacto'] !== '' ? $datos['responsable_contacto'] : null,
            (int)$datos['id_estado_institucion'],
            $datos['usuario_id'],
            (int)$id
        ]);
    }

    public static function eliminar($id, $usuarioId = null) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE instituciones
            SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ?, id_estado_institucion = 2
            WHERE id_institucion = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$usuarioId, (int)$id]);
    }
}
