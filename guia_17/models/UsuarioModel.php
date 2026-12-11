<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class UsuarioModel extends Conexion
{
    /**
     * Registra un nuevo usuario en la base de datos utilizando sentencias preparadas.
     *
     * @param string $tabla Nombre de la tabla
     * @param array<string, mixed> $datos Arreglo asociativo con las claves 'usuario', 'password', 'email'
     * @return bool Retorna true si la inserción fue exitosa, false en caso contrario
     */
    public static function registrarUsuarioModel(string $tabla, array $datos): bool
    {
        try {
            $instanciaConexion = new self();
            $pdo = $instanciaConexion->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "INSERT INTO {$tabla} (usuario, password, email) VALUES (:usuario, :password, :email)";
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindParam(':password', $datos['password'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::registrarUsuarioModel - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Busca un usuario activo por su correo electrónico (Lectura Puntual READ - Guía 14, Punto 4).
     */
    public function obtenerPorEmail(string $email): array | false
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, usuario, email, password FROM usuarios WHERE email = :email AND activo = 1 LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerPorEmail: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene todos los usuarios activos registrados (Guía 14, Punto 2).
     *
     * @return array<int, array<string, mixed>>
     */
    public function obtenerTodosUsuarios(): array
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT id, usuario, email, fecha_registro FROM usuarios WHERE activo = 1 ORDER BY id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerTodosUsuarios: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Consulta un usuario activo por su ID para precarga en formulario de edición (Guía 14, Puntos 3 y 5).
     */
    public function obtenerUsuarioPorId(int $id): array | false
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, usuario, email FROM usuarios WHERE id = :id AND activo = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerUsuarioPorId: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualiza los datos de un usuario existente (Guía 14, Punto 6).
     *
     * @param int $id
     * @param array{usuario: string, email: string} $datos
     */
    public function actualizarUsuario(int $id, array $datos): bool
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE usuarios SET usuario = :usuario, email = :email WHERE id = :id AND activo = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::actualizarUsuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina lógicamente (Soft Delete) un usuario cambiando activo = 0 (Guía 14, Punto 7).
     */
    public function eliminarUsuario(int $id): bool
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE usuarios SET activo = 0 WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::eliminarUsuario: " . $e->getMessage());
            return false;
        }
    }
}
