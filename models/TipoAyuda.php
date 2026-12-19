<?php
require_once __DIR__ . '/../config/database.php';

class TipoAyuda {
    public static function obtenerTodos($busqueda = '') {
        $pdo = Database::getConnection();
        $sql = "SELECT * FROM tipos_comunicacion WHERE deleted_at IS NULL";
        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND (codigo LIKE ? OR nombre LIKE ?)";
            $termino = "%{$busqueda}%";
            $params = [$termino, $termino];
        }

        $sql .= " ORDER BY id_tipo_comunicacion DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function obtenerPorId($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM tipos_comunicacion WHERE id_tipo_comunicacion = ? AND deleted_at IS NULL");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public static function existeCodigo($codigo, $idExcluir = null) {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM tipos_comunicacion WHERE codigo = ? AND deleted_at IS NULL";
        $params = [$codigo];

        if ($idExcluir) {
            $sql .= " AND id_tipo_comunicacion <> ?";
            $params[] = (int)$idExcluir;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function crear($codigo, $nombre, $modulo = 'AYUDAS', $activo = 1) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO tipos_comunicacion (codigo, nombre, modulo_aplicable, activo)
            VALUES (?, ?, ?, ?)
        ");
        $res = $stmt->execute([
            strtoupper(trim($codigo)),
            trim($nombre),
            $modulo,
            $activo ? 1 : 0
        ]);
        return $res ? (int)$pdo->lastInsertId() : false;
    }

    public static function actualizar($id, $codigo, $nombre, $modulo = 'AYUDAS', $activo = 1) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE tipos_comunicacion
            SET codigo = ?, nombre = ?, modulo_aplicable = ?, activo = ?
            WHERE id_tipo_comunicacion = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([
            strtoupper(trim($codigo)),
            trim($nombre),
            $modulo,
            $activo ? 1 : 0,
            (int)$id
        ]);
    }

    public static function eliminar($id) {
        $pdo = Database::getConnection();
        // Baja lógica: el trigger de actualización detecta deleted_at y lo audita como DELETE
        $stmt = $pdo->prepare("
            UPDATE tipos_comunicacion
            SET deleted_at = CURRENT_TIMESTAMP, activo = 0
            WHERE id_tipo_comunicacion = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([(int)$id]);
    }
}
