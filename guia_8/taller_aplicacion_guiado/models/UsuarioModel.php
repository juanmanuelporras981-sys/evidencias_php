<?php
declare(strict_types=1);

// models/UsuarioModel.php
namespace Models;

use Config\Database;
use PDO;

class UsuarioModel {
    private PDO $conexion;

    public function __construct() {
        $this->conexion = Database::conectar();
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
