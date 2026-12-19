<?php
require_once __DIR__ . '/../config/database.php';

class ComunicacionExterna {
    public static function obtenerTodos($busqueda = '') {
        $pdo = Database::getConnection();
        $sql = "
            SELECT ce.*,
                   ext.nombre AS institucion_externa_nombre,
                   dep.nombre AS departamento_interno_nombre,
                   tc.nombre AS tipo_nombre,
                   p.nombre AS prioridad_nombre,
                   p.codigo AS prioridad_codigo,
                   ece.nombre AS estado_nombre,
                   ece.codigo AS estado_codigo
            FROM comunicaciones_externas ce
            INNER JOIN instituciones ext ON ce.id_institucion_externa = ext.id_institucion
            INNER JOIN instituciones dep ON ce.id_departamento_interno = dep.id_institucion
            INNER JOIN tipos_comunicacion tc ON ce.id_tipo_comunicacion = tc.id_tipo_comunicacion
            INNER JOIN prioridades p ON ce.id_prioridad = p.id_prioridad
            INNER JOIN estados_comunicaciones_externas ece ON ce.id_estado = ece.id_estado_externo
            WHERE ce.deleted_at IS NULL
        ";
        $params = [];

        if (!empty($busqueda)) {
            $sql .= " AND (ce.nro_oficio LIKE ? OR ce.asunto LIKE ? OR ext.nombre LIKE ? OR dep.nombre LIKE ?)";
            $termino = "%{$busqueda}%";
            $params = [$termino, $termino, $termino, $termino];
        }

        $sql .= " ORDER BY ce.id_comunicacion_externa DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function obtenerPorId($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM comunicaciones_externas WHERE id_comunicacion_externa = ? AND deleted_at IS NULL");
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public static function generarSiguienteOficio() {
        $pdo = Database::getConnection();
        $total = (int)$pdo->query("SELECT COUNT(*) FROM comunicaciones_externas")->fetchColumn();
        return 'CE-' . date('Y') . '-' . str_pad((string)($total + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function obtenerInstitucionesExternas() {
        $pdo = Database::getConnection();
        return $pdo->query("
            SELECT id_institucion, nombre
            FROM instituciones
            WHERE deleted_at IS NULL AND id_estado_institucion = 1 AND tipo_institucion = 'EXTERNO'
            ORDER BY nombre ASC
        ")->fetchAll();
    }

    public static function obtenerDepartamentosInternos() {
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
            WHERE deleted_at IS NULL AND activo = 1 AND modulo_aplicable IN ('EXTERNO', 'AMBOS', 'TODOS')
            ORDER BY nombre ASC
        ")->fetchAll();
    }

    public static function obtenerPrioridades() {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id_prioridad, nombre FROM prioridades WHERE activo = 1 ORDER BY nivel_orden ASC")->fetchAll();
    }

    public static function obtenerEstados() {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id_estado_externo, nombre FROM estados_comunicaciones_externas WHERE activo = 1 ORDER BY id_estado_externo ASC")->fetchAll();
    }

    public static function crear($datos) {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                INSERT INTO comunicaciones_externas (
                    nro_oficio,
                    tipo_direccion,
                    id_institucion_externa,
                    id_departamento_interno,
                    id_tipo_comunicacion,
                    id_prioridad,
                    id_estado,
                    asunto,
                    descripcion,
                    fecha_documento,
                    persona_contacto,
                    telefono_contacto,
                    created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $datos['nro_oficio'],
                $datos['tipo_direccion'],
                (int)$datos['id_institucion_externa'],
                (int)$datos['id_departamento_interno'],
                (int)$datos['id_tipo_comunicacion'],
                (int)$datos['id_prioridad'],
                (int)$datos['id_estado'],
                $datos['asunto'],
                $datos['descripcion'],
                $datos['fecha_documento'],
                $datos['persona_contacto'] !== '' ? $datos['persona_contacto'] : null,
                $datos['telefono_contacto'] !== '' ? $datos['telefono_contacto'] : null,
                $datos['usuario_id']
            ]);

            $idCe = (int)$pdo->lastInsertId();

            $stmtHist = $pdo->prepare("
                INSERT INTO comunicaciones_externas_historial (id_comunicacion_externa, id_estado, observacion, id_usuario)
                VALUES (?, ?, ?, ?)
            ");
            $stmtHist->execute([
                $idCe,
                (int)$datos['id_estado'],
                'Registro inicial de comunicación externa',
                $datos['usuario_id']
            ]);

            $pdo->commit();
            return $idCe;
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
                UPDATE comunicaciones_externas
                SET nro_oficio = ?,
                    tipo_direccion = ?,
                    id_institucion_externa = ?,
                    id_departamento_interno = ?,
                    id_tipo_comunicacion = ?,
                    id_prioridad = ?,
                    id_estado = ?,
                    asunto = ?,
                    descripcion = ?,
                    fecha_documento = ?,
                    persona_contacto = ?,
                    telefono_contacto = ?,
                    updated_by = ?
                WHERE id_comunicacion_externa = ? AND deleted_at IS NULL
            ");
            $stmt->execute([
                $datos['nro_oficio'],
                $datos['tipo_direccion'],
                (int)$datos['id_institucion_externa'],
                (int)$datos['id_departamento_interno'],
                (int)$datos['id_tipo_comunicacion'],
                (int)$datos['id_prioridad'],
                (int)$datos['id_estado'],
                $datos['asunto'],
                $datos['descripcion'],
                $datos['fecha_documento'],
                $datos['persona_contacto'] !== '' ? $datos['persona_contacto'] : null,
                $datos['telefono_contacto'] !== '' ? $datos['telefono_contacto'] : null,
                $datos['usuario_id'],
                (int)$id
            ]);

            // Solo registramos historial si cambió el estado para evitar entradas redundantes
            if ($estadoAnterior !== null && (int)$estadoAnterior !== (int)$datos['id_estado']) {
                $stmtHist = $pdo->prepare("
                    INSERT INTO comunicaciones_externas_historial (id_comunicacion_externa, id_estado, observacion, id_usuario)
                    VALUES (?, ?, ?, ?)
                ");
                $stmtHist->execute([
                    (int)$id,
                    (int)$datos['id_estado'],
                    'Actualización de estado de comunicación externa',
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
                   ece.nombre AS estado_nombre,
                   c.correo AS usuario_correo
            FROM comunicaciones_externas_historial h
            INNER JOIN estados_comunicaciones_externas ece ON h.id_estado = ece.id_estado_externo
            LEFT JOIN usuario_correos c ON h.id_usuario = c.id_usuario AND c.es_principal = 1 AND c.deleted_at IS NULL
            WHERE h.id_comunicacion_externa = ?
            ORDER BY h.fecha_registro DESC, h.id_historial DESC
        ");
        $stmt->execute([(int)$id]);
        return $stmt->fetchAll();
    }

    public static function eliminar($id, $usuarioId = null) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE comunicaciones_externas
            SET deleted_at = CURRENT_TIMESTAMP, deleted_by = ?
            WHERE id_comunicacion_externa = ? AND deleted_at IS NULL
        ");
        return $stmt->execute([$usuarioId, (int)$id]);
    }
}
