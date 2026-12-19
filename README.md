# SIGAC - Sistema Integral de Gestión

Aplicación web en **PHP puro** y **MySQL** diseñada bajo una estructura sencilla tipo MVC para la administración de solicitudes de ayudas sociales, correspondencia institucional y trazabilidad de operaciones.

## Módulos Principales

* **Autenticación y Roles:** Inicio de sesión por correo electrónico mediante procedimiento almacenado (`sp_autenticar_usuario`) con control de acceso obligatorio por rol.
* **Tipos de Ayuda:** Catálogo de tipos de trámites y comunicaciones con auditoría automática por triggers.
* **Solicitantes:** Registro de personas naturales, jurídicas y organizaciones junto con sus datos de contacto principales.
* **Ayudas Sociales:** Gestión de solicitudes, montos (Bs / USD), prioridades, estados e historial automático de cambios.
* **Comunicaciones Internas y Externas:** Registro y seguimiento de oficios entre dependencias internas y hacia/desde instituciones externas.
* **Usuarios:** Listado de usuarios del sistema y actualización de contraseñas (exclusivo para Administrador).
* **Auditoría / Logs:** Consulta de eventos `INSERT`, `UPDATE` y `DELETE` registrados en `auditoria_logs`.

## Requerimientos

* **PHP** 8.0 o superior (con la extensión `pdo_mysql` habilitada).
* **MySQL** 8.0 o superior.
* *(Opcional)* Docker y Docker Compose si se desea levantar en contenedor.

## Cómo Ejecutarlo

1. **Restaurar la base de datos** usando el respaldo incluido (`respaldo_bd.sql`):

   ```bash
   sudo mysql < respaldo_bd.sql
   ```

2. **Configurar el usuario de base de datos** (o ajustar las credenciales en `config/database.php`):

   ```bash
   sudo mysql -e "CREATE USER IF NOT EXISTS 'sigac_user'@'localhost' IDENTIFIED BY 'Sigac2026.*'; CREATE USER IF NOT EXISTS 'sigac_user'@'127.0.0.1' IDENTIFIED BY 'Sigac2026.*'; GRANT ALL PRIVILEGES ON sigac_php.* TO 'sigac_user'@'localhost'; GRANT ALL PRIVILEGES ON sigac_php.* TO 'sigac_user'@'127.0.0.1'; FLUSH PRIVILEGES;"
   ```

3. **Iniciar el servidor PHP** dentro de la carpeta del proyecto:

   ```bash
   php -S localhost:8080
   ```

4. Abrir en el navegador **[http://localhost:8080](http://localhost:8080)**.

## Credenciales de Prueba

| Rol | Correo | Contraseña | Acceso |
| :--- | :--- | :--- | :--- |
| Administrador | `admin@sigac.com` | `admin123` | Todos los módulos |
| Operador | `operador@sigac.com` | `operador123` | Tipos de Ayuda, Ayudas Sociales, Com. Internas y Externas |
| Gestor de Solicitantes | `solicitantes@sigac.com` | `solicitantes123` | Solicitantes |
| Supervisor | `supervisor@sigac.com` | `supervisor123` | Auditoría / Logs |

## Respaldo de Base de Datos

El archivo **`respaldo_bd.sql`** contiene la estructura completa, datos iniciales, usuarios de prueba, procedimientos y triggers de la base de datos `sigac_php`.

Para generar un nuevo respaldo manual desde la terminal:

```bash
mysqldump -h 127.0.0.1 -u sigac_user -p --no-tablespaces --single-transaction --triggers --databases sigac_php > respaldo_bd.sql
```
