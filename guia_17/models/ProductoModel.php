<?php

declare(strict_types=1);

namespace Models;

use App\Models\Conexion;
use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class ProductoModel extends Conexion
{
    public function registrarProductoModel(string $tabla, array $datos): bool
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return false;
            }

            $sql = "INSERT INTO {$tabla} (categoria_id, codigo, nombre, precio, stock, estado)
                    VALUES (:categoria_id, :codigo, :nombre, :precio, :stock, 1)";
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':categoria_id' => $datos['categoria_id'],
                ':codigo'       => $datos['codigo'],
                ':nombre'       => $datos['nombre'],
                ':precio'       => $datos['precio'],
                ':stock'        => $datos['stock'],
            ]);
        } catch (PDOException $e) {
            error_log("Error en registrarProductoModel: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Registra un producto y sus proveedores asociados mediante transacción PDO (Guía 17).
     */
    public static function registrarProductoProveedoresModel(array $datos, array $proveedoresIds): bool
    {
        $instanciaConexion = new self();
        $pdo = $instanciaConexion->conectar();

        if ($pdo === null) {
            return false;
        }

        try {
            $pdo->beginTransaction();

            $sqlProd = "INSERT INTO productos (categoria_id, codigo, nombre, precio, stock, estado)
                        VALUES (:categoria_id, :codigo, :nombre, :precio, :stock, 1)";
            $stmtProd = $pdo->prepare($sqlProd);
            $stmtProd->bindValue(':categoria_id', (int) $datos['categoria_id'], PDO::PARAM_INT);
            $stmtProd->bindValue(':codigo', (string) $datos['codigo'], PDO::PARAM_STR);
            $stmtProd->bindValue(':nombre', (string) $datos['nombre'], PDO::PARAM_STR);
            $stmtProd->bindValue(':precio', (string) $datos['precio'], PDO::PARAM_STR);
            $stmtProd->bindValue(':stock', (int) $datos['stock'], PDO::PARAM_INT);
            $stmtProd->execute();

            $productoId = (int) $pdo->lastInsertId();

            if (!empty($proveedoresIds)) {
                $sqlPivote = "INSERT INTO producto_proveedor (producto_id, proveedor_id)
                              VALUES (:producto_id, :proveedor_id)";
                $stmtPivote = $pdo->prepare($sqlPivote);

                foreach ($proveedoresIds as $provId) {
                    $provIdInt = (int) $provId;
                    if ($provIdInt > 0) {
                        $stmtPivote->bindValue(':producto_id', $productoId, PDO::PARAM_INT);
                        $stmtPivote->bindValue(':proveedor_id', $provIdInt, PDO::PARAM_INT);
                        $stmtPivote->execute();
                    }
                }
            }

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Error en ProductoModel::registrarProductoProveedoresModel: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Lista todos los productos activos junto con su categoría y sus proveedores agrupados (Guía 17).
     */
    public static function obtenerTodosProductosConProveedoresModel(): array
    {
        try {
            $sql = "SELECT p.id, p.codigo, p.nombre, p.precio, p.stock,
                           c.nombre AS categoria_nombre,
                           GROUP_CONCAT(pr.razon_social SEPARATOR ', ') AS proveedores_nombres
                    FROM productos p
                    INNER JOIN categorias c ON p.categoria_id = c.id
                    LEFT JOIN producto_proveedor pp ON p.id = pp.producto_id
                    LEFT JOIN proveedores pr ON pp.proveedor_id = pr.id AND pr.estado = 1
                    WHERE p.estado = 1
                    GROUP BY p.id, p.codigo, p.nombre, p.precio, p.stock, c.nombre
                    ORDER BY p.id DESC";

            $instanciaConexion = new self();
            $pdo = $instanciaConexion->conectar();

            if ($pdo === null) {
                return [];
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error en ProductoModel::obtenerTodosProductosConProveedoresModel: ' . $e->getMessage());
            return [];
        }
    }

    public static function obtenerProductoPorIdModel(int $id): array | false
    {
        try {
            $instanciaConexion = new self();
            $pdo = $instanciaConexion->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, categoria_id, codigo, nombre, precio, stock
                    FROM productos
                    WHERE id = :id AND estado = 1
                    LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log('Error en ProductoModel::obtenerProductoPorIdModel(): ' . $e->getMessage());
            return false;
        }
    }

    public static function obtenerProveedoresAsignadosModel(int $productoId): array
    {
        try {
            $instanciaConexion = new self();
            $pdo = $instanciaConexion->conectar();

            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT proveedor_id FROM producto_proveedor WHERE producto_id = :producto_id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':producto_id', $productoId, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            error_log('Error en ProductoModel::obtenerProveedoresAsignadosModel(): ' . $e->getMessage());
            return [];
        }
    }

    public static function actualizarProductosConProveedoresModel(array $datos, array $proveedoresIds): bool
    {
        $instanciaConexion = new self();
        $pdo = $instanciaConexion->conectar();

        if ($pdo === null) {
            return false;
        }

        try {
            $pdo->beginTransaction();

            $sqlProd = "UPDATE productos
                        SET categoria_id = :categoria_id,
                            codigo = :codigo,
                            nombre = :nombre,
                            precio = :precio,
                            stock = :stock
                        WHERE id = :id";
            $stmtProd = $pdo->prepare($sqlProd);
            $stmtProd->bindValue(':categoria_id', (int) $datos['categoria_id'], PDO::PARAM_INT);
            $stmtProd->bindValue(':codigo', (string) $datos['codigo'], PDO::PARAM_STR);
            $stmtProd->bindValue(':nombre', (string) $datos['nombre'], PDO::PARAM_STR);
            $stmtProd->bindValue(':precio', (string) $datos['precio'], PDO::PARAM_STR);
            $stmtProd->bindValue(':stock', (int) $datos['stock'], PDO::PARAM_INT);
            $stmtProd->bindValue(':id', (int) $datos['id'], PDO::PARAM_INT);
            $stmtProd->execute();

            $productoId = (int) $datos['id'];

            $stmtDel = $pdo->prepare("DELETE FROM producto_proveedor WHERE producto_id = :producto_id");
            $stmtDel->bindValue(':producto_id', $productoId, PDO::PARAM_INT);
            $stmtDel->execute();

            if (!empty($proveedoresIds)) {
                $sqlPivote = "INSERT INTO producto_proveedor (producto_id, proveedor_id)
                              VALUES (:producto_id, :proveedor_id)";
                $stmtPivote = $pdo->prepare($sqlPivote);

                foreach ($proveedoresIds as $provId) {
                    $proveedorId = (int) $provId;
                    if ($proveedorId > 0) {
                        $stmtPivote->bindValue(':producto_id', $productoId, PDO::PARAM_INT);
                        $stmtPivote->bindValue(':proveedor_id', $proveedorId, PDO::PARAM_INT);
                        $stmtPivote->execute();
                    }
                }
            }

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Error en ProductoModel::actualizarProductosConProveedoresModel: ' . $e->getMessage());
            return false;
        }
    }

    public static function eliminarProductoModel(int $id): bool
    {
        try {
            $instanciaConexion = new self();
            $pdo = $instanciaConexion->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE productos SET estado = 0 WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log('Error en ProductoModel::eliminarProductoModel(): ' . $e->getMessage());
            return false;
        }
    }

    public function listarProductosConCategoriasModel(): array
    {
        try {
            $pdo = $this->conectar();
            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT p.id, p.codigo, p.nombre, p.precio, p.stock, c.nombre AS categoria_nombre
                    FROM productos p
                    INNER JOIN categorias c ON p.categoria_id = c.id
                    WHERE p.estado = 1
                    ORDER BY p.id DESC";
            $stmt = $pdo->prepare($sql);

            if ($stmt->execute()) {
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            return [];
        } catch (PDOException $e) {
            error_log("Error en listarProductosConCategoriasModel: " . $e->getMessage());
            return [];
        }
    }

    public function listarTodasCategoriasModel(): array
    {
        return $this->listarProductosConCategoriasModel();
    }
}
