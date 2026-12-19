DROP TRIGGER IF EXISTS trg_solicitantes_after_insert;
DROP TRIGGER IF EXISTS trg_solicitantes_after_update;
DROP TRIGGER IF EXISTS trg_solicitantes_after_delete;

DELIMITER $$

CREATE TRIGGER trg_solicitantes_after_insert
AFTER INSERT ON solicitantes
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_logs (
        tabla_afectada,
        id_registro,
        accion,
        valores_anteriores,
        valores_nuevos,
        usuario_id,
        ip_origen
    ) VALUES (
        'solicitantes',
        NEW.id_solicitante,
        'INSERT',
        NULL,
        JSON_OBJECT(
            'id_solicitante', NEW.id_solicitante,
            'id_tipo_solicitante', NEW.id_tipo_solicitante,
            'id_estado_solicitante', NEW.id_estado_solicitante,
            'cedula_rif', NEW.cedula_rif,
            'nombres', NEW.nombres,
            'apellidos', NEW.apellidos,
            'persona_contacto', NEW.persona_contacto
        ),
        @auditoria_usuario_id,
        COALESCE(@auditoria_ip_origen, SUBSTRING_INDEX(USER(), '@', -1))
    );
END$$

CREATE TRIGGER trg_solicitantes_after_update
AFTER UPDATE ON solicitantes
FOR EACH ROW
BEGIN
    DECLARE v_accion VARCHAR(10);
    -- Las bajas lógicas modifican deleted_at vía UPDATE; aquí se clasifican como DELETE
    IF NEW.deleted_at IS NOT NULL AND OLD.deleted_at IS NULL THEN
        SET v_accion = 'DELETE';
    ELSE
        SET v_accion = 'UPDATE';
    END IF;

    INSERT INTO auditoria_logs (
        tabla_afectada,
        id_registro,
        accion,
        valores_anteriores,
        valores_nuevos,
        usuario_id,
        ip_origen
    ) VALUES (
        'solicitantes',
        NEW.id_solicitante,
        v_accion,
        JSON_OBJECT(
            'id_solicitante', OLD.id_solicitante,
            'id_tipo_solicitante', OLD.id_tipo_solicitante,
            'id_estado_solicitante', OLD.id_estado_solicitante,
            'cedula_rif', OLD.cedula_rif,
            'nombres', OLD.nombres,
            'apellidos', OLD.apellidos,
            'persona_contacto', OLD.persona_contacto
        ),
        IF(v_accion = 'DELETE', NULL, JSON_OBJECT(
            'id_solicitante', NEW.id_solicitante,
            'id_tipo_solicitante', NEW.id_tipo_solicitante,
            'id_estado_solicitante', NEW.id_estado_solicitante,
            'cedula_rif', NEW.cedula_rif,
            'nombres', NEW.nombres,
            'apellidos', NEW.apellidos,
            'persona_contacto', NEW.persona_contacto
        )),
        @auditoria_usuario_id,
        COALESCE(@auditoria_ip_origen, SUBSTRING_INDEX(USER(), '@', -1))
    );
END$$

CREATE TRIGGER trg_solicitantes_after_delete
AFTER DELETE ON solicitantes
FOR EACH ROW
BEGIN
    INSERT INTO auditoria_logs (
        tabla_afectada,
        id_registro,
        accion,
        valores_anteriores,
        valores_nuevos,
        usuario_id,
        ip_origen
    ) VALUES (
        'solicitantes',
        OLD.id_solicitante,
        'DELETE',
        JSON_OBJECT(
            'id_solicitante', OLD.id_solicitante,
            'id_tipo_solicitante', OLD.id_tipo_solicitante,
            'id_estado_solicitante', OLD.id_estado_solicitante,
            'cedula_rif', OLD.cedula_rif,
            'nombres', OLD.nombres,
            'apellidos', OLD.apellidos,
            'persona_contacto', OLD.persona_contacto
        ),
        NULL,
        @auditoria_usuario_id,
        COALESCE(@auditoria_ip_origen, SUBSTRING_INDEX(USER(), '@', -1))
    );
END$$

DELIMITER ;
