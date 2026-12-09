<?php
declare(strict_types=1);

// Ejercicio 2: Modelo con Conexion POO (PDO) y Proteccion de Base de Datos
namespace App\Models;

use PDO;
use PDOException;

class UsuarioModel {
    private PDO $conexion;

    public function __construct() {
        try {
            // Configurado por defecto para XAMPP / Laragon (usuario root, sin contrasena)
            $dsn = "mysql:host=localhost;dbname=sena_adso_db;charset=utf8mb4";
            $this->conexion = new PDO($dsn, "root", "", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            error_log("Error de conexion a BD en el Modelo: " . $e->getMessage());
            throw new PDOException("Error de conexion a la base de datos 'sena_adso_db'. Asegurate de importar el archivo SQL en phpMyAdmin.");
        }
    }

    public function obtenerPorId(int $id): ?array {
        $sql = "SELECT id_usuario, nombre, email, rol FROM usuarios WHERE id_usuario = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $resultado = $stmt->fetch();
        return $resultado !== false ? $resultado : null;
    }
}

// Si se abre este archivo directamente en el navegador, prueba la conexion PDO en lugar de mostrar pantalla en blanco
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    echo "<h3>Ejercicio 2: UsuarioModel.php cargado correctamente</h3>";
    try {
        $modelo = new UsuarioModel();
        $ejemplo = $modelo->obtenerPorId(105);
        echo "<p style='color:green;'>Conexion exitosa a MySQL (sena_adso_db). Prueba con ID 105:</p>";
        echo "<pre>" . htmlspecialchars(print_r($ejemplo, true), ENT_QUOTES, 'UTF-8') . "</pre>";
    } catch (PDOException $e) {
        echo "<p style='color:red;'>" . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
    }
}
