DROP PROCEDURE IF EXISTS sp_autenticar_usuario;

DELIMITER $$

CREATE PROCEDURE sp_autenticar_usuario(
    IN p_correo VARCHAR(150)
)
BEGIN
    -- El INNER JOIN con roles activos impide autenticar usuarios sin un rol habilitado
    SELECT 
        u.id_usuario,
        u.id_rol,
        u.password_hash,
        u.nombres,
        u.apellidos,
        c.correo,
        r.nombre AS rol_nombre,
        eu.codigo AS estado_codigo
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol AND r.activo = 1
    INNER JOIN usuario_correos c ON u.id_usuario = c.id_usuario AND c.correo = p_correo AND c.deleted_at IS NULL
    LEFT JOIN estados_usuarios eu ON u.id_estado_usuario = eu.id_estado_usuario
    WHERE u.deleted_at IS NULL
    LIMIT 1;
END$$

DELIMITER ;
