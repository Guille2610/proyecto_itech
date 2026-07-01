<?php
/**
 * Ítem 15: Clase para la Conexión, con funciones de base de datos.
 */
class Database
{
    private static string $host = '127.0.0.1';
    private static string $db   = 'parcial_3';
    private static string $user = 'root';
    private static string $pass = '';
    private static ?PDO $conn = null;

    // Singleton: reutiliza una sola conexión
    public static function getConnection(): PDO
    {
        if (self::$conn === null) {
            $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db . ";charset=utf8mb4";
            try {
                self::$conn = new PDO($dsn, self::$user, self::$pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
        return self::$conn;
    }

    // Ejecuta un SELECT y devuelve todas las filas
    public static function select(string $sql, array $params = []): array
    {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Ejecuta INSERT/UPDATE/DELETE
    public static function execute(string $sql, array $params = []): bool
    {
        $stmt = self::getConnection()->prepare($sql);
        return $stmt->execute($params);
    }

    // Devuelve el id del último INSERT
    public static function lastInsertId(): string
    {
        return self::getConnection()->lastInsertId();
    }
}
