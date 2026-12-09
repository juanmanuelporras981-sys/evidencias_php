<?php
declare(strict_types=1);

// models/EmpresaModel.php
namespace Models;

use Config\Database;
use PDO;
use PDOException;

class EmpresaModel {
    private PDO $conexion;

    public function __construct() {
        $this->conexion = Database::conectar();
    }

    public function registrarEmpresa(
        string $nit,
        string $razonSocial,
        string $sector,
        string $correo,
        string $telefono,
        string $direccion
    ): bool {
        try {
            $sql = "INSERT INTO empresas_clientes (nit, razon_social, sector_economico, correo, telefono, direccion, municipio)
                    VALUES (:nit, :razon_social, :sector, :correo, :telefono, :direccion, 'Girardot')";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':nit', $nit, PDO::PARAM_STR);
            $stmt->bindValue(':razon_social', $razonSocial, PDO::PARAM_STR);
            $stmt->bindValue(':sector', $sector, PDO::PARAM_STR);
            $stmt->bindValue(':correo', $correo, PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $telefono, PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $direccion, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al insertar empresa en BD: " . $e->getMessage());
            throw new PDOException("No se pudo registrar la empresa (verifique que el NIT no este duplicado).");
        }
    }

    public function listarEmpresas(): array {
        try {
            $sql = "SELECT id_empresa, nit, razon_social, sector_economico, correo, telefono, direccion, fecha_registro
                    FROM empresas_clientes
                    ORDER BY id_empresa DESC";
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al consultar empresas en BD: " . $e->getMessage());
            throw new PDOException("Error interno al consultar el listado de empresas.");
        }
    }
}
