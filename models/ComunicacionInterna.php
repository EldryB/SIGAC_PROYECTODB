<?php
require_once __DIR__ . '/../config/database.php';

class ComunicacionInterna {
    public static function obtenerTodos($busqueda = '') {
        $pdo = Database::getConnection();
        $sql = "
            SELECT ci.*,
                   em.nombre AS emisor_nombre,
                   rec.nombre AS receptor_nombre,
                   tc.nombre AS tipo_nombre,
                   p.nombre AS prioridad_nombre,
                   p.codigo AS prioridad_codigo,
                   eci.nombre AS estado_nombre,
                   eci.codigo AS estado_codigo
            FROM comunicaciones_internas ci
            INNER JOIN instituciones em ON ci.id_emisor = em.id_institucion
            INNER JOIN instituciones rec ON ci.id_receptor = rec.id_institucion
            INNER JOIN tipos_comunicacion tc ON ci.id_tipo_comunicacion = tc.id_tipo_comunicacion
            INNER JOIN prioridades p ON ci.id_prioridad = p.id_prioridad
            INNER JOIN estados_comunicaciones_internas eci ON ci.id_estado = eci.id_estado_interno
            WHERE ci.deleted_at IS NULL
        ";
        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND (ci.nro_oficio LIKE ? OR ci.asunto LIKE ? OR em.nombre LIKE ? OR rec.nombre LIKE ?)";
            $termino = "%{$busqueda}%";
            $params = [$termino, $termino, $termino, $termino];
        }

        $sql .= " ORDER BY ci.id_comunicacion_interna DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function obtenerPorId($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM comunicaciones_internas WHERE id_comunicacion_interna = ? AND deleted_at IS NULL");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public static function existeOficio($nroOficio, $idExcluir = null) {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM comunicaciones_internas WHERE nro_oficio = ?";
        $params = [$nroOficio];

        if ($idExcluir) {
            $sql .= " AND id_comunicacion_interna <> ?";
            $params[] = (int)$idExcluir;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function generarSiguienteOficio() {
        $pdo = Database::getConnection();
        $total = (int)$pdo->query("SELECT COUNT(*) FROM comunicaciones_internas")->fetchColumn();
        return 'CI-' . date('Y') . '-' . str_pad((string)($total + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function obtenerDependencias() {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT id_institucion, nombre
            FROM instituciones
            WHERE deleted_at IS NULL AND id_estado_institucion = 1 AND tipo_institucion = 'INTERNO'
            ORDER BY id_institucion ASC
        ")->fetchAll();
    }

    public static function obtenerTipos() {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT id_tipo_comunicacion, nombre
            FROM tipos_comunicacion
            WHERE deleted_at IS NULL AND activo = 1 AND modulo_aplicable IN ('INTERNO', 'AMBOS', 'TODOS')
            ORDER BY nombre ASC
        ")->fetchAll();
    }

    public static function obtenerPrioridades() {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id_prioridad, nombre FROM prioridades WHERE activo = 1 ORDER BY nivel_orden ASC")->fetchAll();
    }

    public static function obtenerEstados() {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id_estado_interno, nombre FROM estados_comunicaciones_internas WHERE activo = 1 ORDER BY id_estado_interno ASC")->fetchAll();
    }

    public static function crear($datos) {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                INSERT INTO comunicaciones_internas (
                    nro_oficio,
                    id_emisor,
                    id_receptor,
                    id_tipo_comunicacion,
                    id_prioridad,
                    id_estado,
                    asunto,
                    descripcion,
                    fecha_documento,
                    created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $datos['nro_oficio'],
                (int)$datos['id_emisor'],
                (int)$datos['id_receptor'],
                (int)$datos['id_tipo_comunicacion'],
                (int)$datos['id_prioridad'],
                (int)$datos['id_estado'],
                $datos['asunto'],
                $datos['descripcion'],
                $datos['fecha_documento'],
                $datos['usuario_id']
            ]);

            $idCi = (int)$pdo->lastInsertId();

            $stmtHist = $pdo->prepare("
                INSERT INTO comunicaciones_internas_historial (id_comunicacion_interna, id_estado, observacion, id_usuario)
                VALUES (?, ?, ?, ?)
            ");
            $stmtHist->execute([
                $idCi,
                (int)$datos['id_estado'],
                'Registro inicial de comunicación interna',
                $datos['usuario_id']
            ]);

            $pdo->commit();
            return $idCi;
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
                UPDATE comunicaciones_internas
                SET nro_oficio = ?,
                    id_emisor = ?,
                    id_receptor = ?,
                    id_tipo_comunicacion = ?,
                    id_prioridad = ?,
                    id_estado = ?,
                    asunto = ?,
                    descripcion = ?,
                    fecha_documento = ?,
                    updated_by = ?
                WHERE id_comunicacion_interna = ? AND deleted_at IS NULL
            ");
            $stmt->execute([
                $datos['nro_oficio'],
                (int)$datos['id_emisor'],
                (int)$datos['id_receptor'],
                (int)$datos['id_tipo_comunicacion'],
                (int)$datos['id_prioridad'],
                (int)$datos['id_estado'],
                $datos['asunto'],
                $datos['descripcion'],
                $datos['fecha_documento'],
                $datos['usuario_id'],
                (int)$id
            ]);

            // Solo registramos historial si cambió el estado para evitar entradas redundantes
            if ($estadoAnterior !== null && (int)$estadoAnterior !== (int)$datos['id_estado']) {
                $stmtHist = $pdo->prepare("
                    INSERT INTO comunicaciones_internas_historial (id_comunicacion_interna, id_estado, observacion, id_usuario)
                    VALUES (?, ?, ?, ?)
                ");
                $stmtHist->execute([
                    (int)$id,
                    (int)$datos['id_estado'],
                    'Actualización de estado de comunicación interna',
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
                   eci.nombre AS estado_nombre,
                   c.correo AS usuario_correo
            FROM comunicaciones_internas_historial h
            INNER JOIN estados_comunicaciones_internas eci ON h.id_estado = eci.id_estado_interno
            LEFT JOIN usuario_correos c ON h.id_usuario = c.id_usuario AND c.es_principal = 1 AND c.deleted_at IS NULL
            WHERE h.id_comunicacion_interna = ?
            ORDER BY h.fecha_registro DESC, h.id_historial DESC
        ");
        $stmt->execute([(int)$id]);
        return $stmt->fetchAll();
    }

    public static function eliminar($id, $usuarioId = null) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE comunicaciones_internas
            SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ?
            WHERE id_comunicacion_interna = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$usuarioId, (int)$id]);
    }
}
