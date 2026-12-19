<?php
require_once __DIR__ . '/../config/database.php';

class AuditoriaLog {
    public static function obtenerTodos($filtroAccion = null, $limite = 100) {
        $pdo = Database::getConnection();
        $accionValida = in_array($filtroAccion, ['INSERT', 'UPDATE', 'DELETE'], true);

        $sql = "
            SELECT a.*, c.correo, u.nombres, u.apellidos
            FROM auditoria_logs a
            LEFT JOIN usuarios u ON a.usuario_id = u.id_usuario
            LEFT JOIN usuario_correos c ON u.id_usuario = c.id_usuario AND c.es_principal = 1 AND c.deleted_at IS NULL
        ";

        if ($accionValida) {
            $sql .= " WHERE a.accion = ?";
        }
        $sql .= " ORDER BY a.fecha_hora DESC LIMIT ?";

        $stmt = $pdo->prepare($sql);
        $pos = 1;
        if ($accionValida) {
            $stmt->bindValue($pos++, $filtroAccion, PDO::PARAM_STR);
        }
        $stmt->bindValue($pos, (int)$limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
