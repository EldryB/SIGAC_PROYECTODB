<?php
class Database {
    private static $host = '127.0.0.1';
    private static $port = '3306';
    private static $db = 'sigac_php';
    private static $user = 'sigac_user';
    private static $pass = 'Sigac2026.*';
    private static $charset = 'utf8mb4';
    private static $pdo = null;
    private static $auditoriaConfigurada = false;

    public static function getConnection() {
        if (self::$pdo === null) {
            $host = getenv('DB_HOST') ?: self::$host;
            $port = getenv('DB_PORT') ?: self::$port;
            $db = getenv('DB_NAME') ?: self::$db;
            $user = getenv('DB_USER') ?: self::$user;
            $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : self::$pass;

            $dsn = "mysql:host={$host};port={$port};dbname={$db};charset=" . self::$charset;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            try {
                self::$pdo = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                die("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }

        // Exponemos usuario e IP a MySQL una vez por petición para que los triggers los registren
        if (!self::$auditoriaConfigurada && session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['usuario']['id_usuario'])) {
            $userId = (int)$_SESSION['usuario']['id_usuario'];
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
            }
            $stmt = self::$pdo->prepare("SET @auditoria_usuario_id = ?, @auditoria_ip_origen = ?");
            $stmt->execute([$userId, $ip]);
            self::$auditoriaConfigurada = true;
        }

        return self::$pdo;
    }
}
