<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class ProductoModel extends Conexion
{
    /**
     * Obtiene la totalidad de productos registrados en la base de datos
     * aplicando sentencias preparadas y fetchAll(PDO::FETCH_ASSOC).
     *
     * @return array<int, array<string, mixed>>
     */
    public function obtenerTodos(): array
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT id, codigo, nombre, categoria, precio, stock, fecha_registro
                    FROM productos
                    ORDER BY id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en ProductoModel::obtenerTodos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Registra un producto nuevo (útil para probar inserciones y escape XSS en el listado).
     *
     * @param array<string, mixed> $datos
     */
    public function registrarProducto(array $datos): bool
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "INSERT INTO productos (codigo, nombre, categoria, precio, stock)
                    VALUES (:codigo, :nombre, :categoria, :precio, :stock)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':codigo', (string) $datos['codigo'], PDO::PARAM_STR);
            $stmt->bindValue(':nombre', (string) $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindValue(':categoria', (string) $datos['categoria'], PDO::PARAM_STR);
            $stmt->bindValue(':precio', (float) $datos['precio']);
            $stmt->bindValue(':stock', (int) $datos['stock'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en ProductoModel::registrarProducto: " . $e->getMessage());
            return false;
        }
    }
}
