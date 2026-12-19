<?php
require_once __DIR__ . '/../config/database.php';

class Solicitante {
    public static function obtenerTodos($busqueda = '') {
        $pdo = Database::getConnection();
        $sql = "
            SELECT s.*,
                   ts.nombre AS tipo_nombre,
                   es.codigo AS estado_codigo,
                   es.nombre AS estado_nombre,
                   t.numero AS telefono,
                   c.correo AS correo
            FROM solicitantes s
            INNER JOIN tipos_solicitante ts ON s.id_tipo_solicitante = ts.id_tipo_solicitante
            INNER JOIN estados_solicitantes es ON s.id_estado_solicitante = es.id_estado_solicitante
            LEFT JOIN solicitante_telefonos t ON s.id_solicitante = t.id_solicitante AND t.es_principal = 1 AND t.deleted_at IS NULL
            LEFT JOIN solicitante_correos c ON s.id_solicitante = c.id_solicitante AND c.es_principal = 1 AND c.deleted_at IS NULL
            WHERE s.deleted_at IS NULL
        ";
        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND (s.cedula_rif LIKE ? OR s.nombres LIKE ? OR s.apellidos LIKE ?)";
            $termino = "%{$busqueda}%";
            $params = [$termino, $termino, $termino];
        }

        $sql .= " ORDER BY s.id_solicitante DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function obtenerPorId($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT s.*,
                   t.numero AS telefono,
                   c.correo AS correo,
                   d.direccion AS direccion
            FROM solicitantes s
            LEFT JOIN solicitante_telefonos t ON s.id_solicitante = t.id_solicitante AND t.es_principal = 1 AND t.deleted_at IS NULL
            LEFT JOIN solicitante_correos c ON s.id_solicitante = c.id_solicitante AND c.es_principal = 1 AND c.deleted_at IS NULL
            LEFT JOIN solicitante_direcciones d ON s.id_solicitante = d.id_solicitante AND d.es_principal = 1 AND d.deleted_at IS NULL
            WHERE s.id_solicitante = ? AND s.deleted_at IS NULL
        ");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public static function obtenerTipos() {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM tipos_solicitante WHERE activo = 1 ORDER BY id_tipo_solicitante ASC")->fetchAll();
    }

    public static function obtenerEstados() {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM estados_solicitantes WHERE activo = 1 ORDER BY id_estado_solicitante ASC")->fetchAll();
    }

    public static function existeCedula($cedulaRif, $idExcluir = null) {
        $pdo = Database::getConnection();
        // La cédula/RIF es única en toda la tabla, incluyendo registros con baja lógica
        $sql = "SELECT COUNT(*) FROM solicitantes WHERE cedula_rif = ?";
        $params = [$cedulaRif];

        if ($idExcluir) {
            $sql .= " AND id_solicitante <> ?";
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
            $stmt = $pdo->prepare("
                INSERT INTO solicitantes (
                    id_tipo_solicitante,
                    id_estado_solicitante,
                    cedula_rif,
                    nombres,
                    apellidos,
                    persona_contacto,
                    fecha_nacimiento,
                    created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                (int)$datos['id_tipo_solicitante'],
                (int)$datos['id_estado_solicitante'],
                $datos['cedula_rif'],
                $datos['nombres'],
                $datos['apellidos'] !== '' ? $datos['apellidos'] : null,
                $datos['persona_contacto'] !== '' ? $datos['persona_contacto'] : null,
                $datos['fecha_nacimiento'] !== '' ? $datos['fecha_nacimiento'] : null,
                $datos['usuario_id']
            ]);

            $idSolicitante = (int)$pdo->lastInsertId();
            self::sincronizarContactos($pdo, $idSolicitante, $datos);

            $pdo->commit();
            return $idSolicitante;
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
                UPDATE solicitantes
                SET id_tipo_solicitante = ?,
                    id_estado_solicitante = ?,
                    cedula_rif = ?,
                    nombres = ?,
                    apellidos = ?,
                    persona_contacto = ?,
                    fecha_nacimiento = ?,
                    updated_by = ?
                WHERE id_solicitante = ? AND deleted_at IS NULL
            ");
            $stmt->execute([
                (int)$datos['id_tipo_solicitante'],
                (int)$datos['id_estado_solicitante'],
                $datos['cedula_rif'],
                $datos['nombres'],
                $datos['apellidos'] !== '' ? $datos['apellidos'] : null,
                $datos['persona_contacto'] !== '' ? $datos['persona_contacto'] : null,
                $datos['fecha_nacimiento'] !== '' ? $datos['fecha_nacimiento'] : null,
                $datos['usuario_id'],
                (int)$id
            ]);

            self::sincronizarContactos($pdo, (int)$id, $datos);

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function sincronizarContactos($pdo, $idSolicitante, $datos) {
        self::guardarContactoPrincipal($pdo, 'solicitante_telefonos', 'id_solicitante_telefono', 'numero', $idSolicitante, $datos['telefono'], $datos['usuario_id']);
        self::guardarContactoPrincipal($pdo, 'solicitante_correos', 'id_solicitante_correo', 'correo', $idSolicitante, $datos['correo'], $datos['usuario_id']);
        self::guardarContactoPrincipal($pdo, 'solicitante_direcciones', 'id_solicitante_direccion', 'direccion', $idSolicitante, $datos['direccion'], $datos['usuario_id']);
    }

    private static function guardarContactoPrincipal($pdo, $tabla, $pk, $columna, $idSolicitante, $valor, $usuarioId) {
        $stmtBuscar = $pdo->prepare("SELECT {$pk} FROM {$tabla} WHERE id_solicitante = ? AND es_principal = 1 AND deleted_at IS NULL LIMIT 1");
        $stmtBuscar->execute([$idSolicitante]);
        $existente = $stmtBuscar->fetchColumn();

        if (!empty($valor)) {
            if ($existente) {
                $stmtUpd = $pdo->prepare("UPDATE {$tabla} SET {$columna} = ?, updated_by = ? WHERE {$pk} = ?");
                $stmtUpd->execute([$valor, $usuarioId, (int)$existente]);
            } else {
                $stmtIns = $pdo->prepare("INSERT INTO {$tabla} (id_solicitante, {$columna}, es_principal, created_by) VALUES (?, ?, 1, ?)");
                $stmtIns->execute([$idSolicitante, $valor, $usuarioId]);
            }
        } elseif ($existente) {
            // Si el campo se vacía al editar, damos de baja lógica al contacto existente
            $stmtDel = $pdo->prepare("UPDATE {$tabla} SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ? WHERE {$pk} = ?");
            $stmtDel->execute([$usuarioId, (int)$existente]);
        }
    }

    public static function eliminar($id, $usuarioId = null) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE solicitantes
            SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ?
            WHERE id_solicitante = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$usuarioId, (int)$id]);
    }
}
