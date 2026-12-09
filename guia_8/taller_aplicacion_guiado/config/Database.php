<?php
declare(strict_types=1);

// config/Database.php
namespace Config;

use PDO;
use PDOException;

class Database {
    private static string $host = 'localhost';
    private static string $dbName = 'sena_adso_db';
    private static string $user = 'root';
    private static string $pass = '';

    public static function conectar(): PDO {
        try {
            $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbName . ";charset=utf8mb4";
            return new PDO($dsn, self::$user, self::$pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            error_log("Error de conexion PDO: " . $e->getMessage());
            throw new PDOException("No se pudo conectar a la base de datos '" . self::$dbName . "'. Verifica que MySQL este encendido y hayas importado base_datos_guia_8.sql.");
        }
    }
}
