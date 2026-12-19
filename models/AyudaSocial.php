<?php
require_once __DIR__ . '/../config/database.php';

class AyudaSocial {
    public static function obtenerTodos($busqueda = '') {
        $pdo = Database::getConnection();
        $sql = "
            SELECT a.*,
                   s.cedula_rif,
                   s.nombres AS solicitante_nombres,
                   s.apellidos AS solicitante_apellidos,
                   i.nombre AS departamento_nombre,
                   tc.nombre AS tipo_nombre,
                   p.nombre AS prioridad_nombre,
                   p.codigo AS prioridad_codigo,
                   ea.nombre AS estado_nombre,
                   ea.codigo AS estado_codigo
            FROM ayudas_sociales a
            INNER JOIN solicitantes s ON a.id_solicitante = s.id_solicitante
            INNER JOIN instituciones i ON a.id_departamento_ejecutor = i.id_institucion
            INNER JOIN tipos_comunicacion tc ON a.id_tipo_comunicacion = tc.id_tipo_comunicacion
            INNER JOIN prioridades p ON a.id_prioridad = p.id_prioridad
            INNER JOIN estados_ayudas ea ON a.id_estado = ea.id_estado_ayuda
            WHERE a.deleted_at IS NULL
        ";
        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND (a.codigo_solicitud LIKE ? OR a.asunto LIKE ? OR s.cedula_rif LIKE ? OR s.nombres LIKE ? OR s.apellidos LIKE ?)";
            $termino = "%{$busqueda}%";
            $params = [$termino, $termino, $termino, $termino, $termino];
        }

        $sql .= " ORDER BY a.id_ayuda DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function obtenerPorId($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM ayudas_sociales WHERE id_ayuda = ? AND deleted_at IS NULL");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public static function existeCodigo($codigo, $idExcluir = null) {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM ayudas_sociales WHERE codigo_solicitud = ?";
        $params = [$codigo];

        if ($idExcluir) {
            $sql .= " AND id_ayuda <> ?";
            $params[] = (int)$idExcluir;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function generarSiguienteCodigo() {
        $pdo = Database::getConnection();
        $total = (int)$pdo->query("SELECT COUNT(*) FROM ayudas_sociales")->fetchColumn();
        return 'AYU-' . date('Y') . '-' . str_pad((string)($total + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function obtenerSolicitantes() {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT id_solicitante, cedula_rif, nombres, apellidos
            FROM solicitantes
            WHERE deleted_at IS NULL
            ORDER BY nombres ASC, apellidos ASC
        ")->fetchAll();
    }

    public static function obtenerDepartamentos() {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT id_institucion, nombre
            FROM instituciones
            WHERE deleted_at IS NULL AND id_estado_institucion = 1 AND tipo_institucion = 'INTERNO'
            ORDER BY id_institucion ASC
        ")->fetchAll();
    }

    public static function obtenerTiposAyuda() {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT id_tipo_comunicacion, codigo, nombre
            FROM tipos_comunicacion
            WHERE deleted_at IS NULL AND activo = 1 AND modulo_aplicable IN ('AYUDAS', 'TODOS')
            ORDER BY nombre ASC
        ")->fetchAll();
    }

    public static function obtenerPrioridades() {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT id_prioridad, nombre
            FROM prioridades
            WHERE activo = 1
            ORDER BY nivel_orden ASC
        ")->fetchAll();
    }

    public static function obtenerEstados() {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT id_estado_ayuda, nombre
            FROM estados_ayudas
            WHERE activo = 1
            ORDER BY id_estado_ayuda ASC
        ")->fetchAll();
    }

    public static function crear($datos) {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                INSERT INTO ayudas_sociales (
                    codigo_solicitud,
                    id_solicitante,
                    id_departamento_ejecutor,
                    id_tipo_comunicacion,
                    id_prioridad,
                    id_estado,
                    asunto,
                    descripcion,
                    monto_solicitado_bs,
                    monto_solicitado_usd,
                    monto_aprobado_bs,
                    monto_aprobado_usd,
                    fecha_solicitud,
                    created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $datos['codigo_solicitud'],
                (int)$datos['id_solicitante'],
                (int)$datos['id_departamento_ejecutor'],
                (int)$datos['id_tipo_comunicacion'],
                (int)$datos['id_prioridad'],
                (int)$datos['id_estado'],
                $datos['asunto'],
                $datos['descripcion'],
                $datos['monto_solicitado_bs'],
                $datos['monto_solicitado_usd'],
                $datos['monto_aprobado_bs'],
                $datos['monto_aprobado_usd'],
                $datos['fecha_solicitud'],
                $datos['usuario_id']
            ]);

            $idAyuda = (int)$pdo->lastInsertId();

            $stmtHist = $pdo->prepare("
                INSERT INTO ayudas_sociales_historial (id_ayuda, id_estado, observacion, id_usuario)
                VALUES (?, ?, ?, ?)
            ");
            $stmtHist->execute([
                $idAyuda,
                (int)$datos['id_estado'],
                'Registro inicial de solicitud',
                $datos['usuario_id']
            ]);

            $pdo->commit();
            return $idAyuda;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function actualizar($id, $datos, $estadoAnterior = null) {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                UPDATE ayudas_sociales
                SET codigo_solicitud = ?,
                    id_solicitante = ?,
                    id_departamento_ejecutor = ?,
                    id_tipo_comunicacion = ?,
                    id_prioridad = ?,
                    id_estado = ?,
                    asunto = ?,
                    descripcion = ?,
                    monto_solicitado_bs = ?,
                    monto_solicitado_usd = ?,
                    monto_aprobado_bs = ?,
                    monto_aprobado_usd = ?,
                    fecha_solicitud = ?,
                    updated_by = ?
                WHERE id_ayuda = ? AND deleted_at IS NULL
            ");
            $stmt->execute([
                $datos['codigo_solicitud'],
                (int)$datos['id_solicitante'],
                (int)$datos['id_departamento_ejecutor'],
                (int)$datos['id_tipo_comunicacion'],
                (int)$datos['id_prioridad'],
                (int)$datos['id_estado'],
                $datos['asunto'],
                $datos['descripcion'],
                $datos['monto_solicitado_bs'],
                $datos['monto_solicitado_usd'],
                $datos['monto_aprobado_bs'],
                $datos['monto_aprobado_usd'],
                $datos['fecha_solicitud'],
                $datos['usuario_id'],
                (int)$id
            ]);

            // Solo registramos historial si cambió el estado para evitar entradas redundantes
            if ($estadoAnterior !== null && (int)$estadoAnterior !== (int)$datos['id_estado']) {
                $stmtHist = $pdo->prepare("
                    INSERT INTO ayudas_sociales_historial (id_ayuda, id_estado, observacion, id_usuario)
                    VALUES (?, ?, ?, ?)
                ");
                $stmtHist->execute([
                    (int)$id,
                    (int)$datos['id_estado'],
                    'Actualización de estado de la solicitud',
                    $datos['usuario_id']
                ]);
            }

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function obtenerHistorial($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            SELECT h.fecha_registro,
                   h.observacion,
                   ea.nombre AS estado_nombre,
                   c.correo AS usuario_correo
            FROM ayudas_sociales_historial h
            INNER JOIN estados_ayudas ea ON h.id_estado = ea.id_estado_ayuda
            LEFT JOIN usuario_correos c ON h.id_usuario = c.id_usuario AND c.es_principal = 1 AND c.deleted_at IS NULL
            WHERE h.id_ayuda = ?
            ORDER BY h.fecha_registro DESC, h.id_historial DESC
        ");
        $stmt->execute([(int)$id]);
        return $stmt->fetchAll();
    }

    public static function eliminar($id, $usuarioId = null) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE ayudas_sociales
            SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ?
            WHERE id_ayuda = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$usuarioId, (int)$id]);
    }
}
