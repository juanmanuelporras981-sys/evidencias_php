<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Conexion;
use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class CategoriaModel extends Conexion
{
    public function registrarCategoriaModel(string $tabla, array $datos): string
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return 'error';
            }

            $stmt = $pdo->prepare(
                "INSERT INTO {$tabla} (nombre, descripcion, estado) VALUES (:nombre, :descripcion, 1)"
            );

            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);

            if ($stmt->execute()) {
                return 'ok';
            }

            return 'error';
        } catch (PDOException $e) {
            error_log("Error en registrarCategoriaModel: " . $e->getMessage());
            return 'error';
        }
    }

    public function obtenerCategoriasModel(): array
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return [];
            }

            $stmt = $pdo->prepare(
                "SELECT id, nombre FROM categorias WHERE estado = 1 ORDER BY nombre ASC"
            );
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Error en obtenerCategoriasModel: " . $e->getMessage());
            return [];
        }
    }
}
