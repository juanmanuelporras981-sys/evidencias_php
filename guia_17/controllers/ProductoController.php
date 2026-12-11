<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoriaModel;
use Models\ProductoModel;

class ProductoController
{
    private CategoriaModel $categoriaModel;

    public function __construct()
    {
        $this->categoriaModel = new CategoriaModel();
    }

    public function mostrarFormularioCrear(): array
    {
        return $this->categoriaModel->obtenerCategoriasModel();
    }

    public function obtenerCategoriasController(): array
    {
        return $this->categoriaModel->obtenerCategoriasModel();
    }

    public function registrarProductoController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo'], $_POST['nombre'])) {
            $datosProducto = [
                'codigo'       => trim((string) (filter_input(INPUT_POST, 'codigo', FILTER_DEFAULT) ?? '')),
                'nombre'       => trim((string) (filter_input(INPUT_POST, 'nombre', FILTER_DEFAULT) ?? '')),
                'precio'       => filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT),
                'stock'        => filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT),
                'categoria_id' => filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT),
            ];

            $proveedoresIds = $_POST['proveedores'] ?? [];

            if (
                $datosProducto['precio'] !== false && $datosProducto['precio'] !== null &&
                $datosProducto['categoria_id'] !== false && $datosProducto['categoria_id'] !== null &&
                $datosProducto['stock'] !== false && $datosProducto['stock'] !== null &&
                !empty($datosProducto['nombre']) && !empty($datosProducto['codigo'])
            ) {
                $success = ProductoModel::registrarProductoProveedoresModel(
                    $datosProducto,
                    (array) $proveedoresIds
                );

                if ($success) {
                    header('Location: index.php?action=producto_registrar&msg=ok');
                    exit;
                }
            }

            header('Location: index.php?action=producto_registrar&msg=error');
            exit;
        }
    }

    public function listarProductosConProveedoresController(): array
    {
        return ProductoModel::obtenerTodosProductosConProveedoresModel();
    }

    public function listarProductosConCategoriasController(): array
    {
        $productoModel = new ProductoModel();
        return $productoModel->listarProductosConCategoriasModel();
    }

    public function actualizarProductoController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $datosProducto = [
                'id'           => (int) $_POST['id'],
                'categoria_id' => filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT),
                'codigo'       => trim((string) (filter_input(INPUT_POST, 'codigo', FILTER_DEFAULT) ?? '')),
                'nombre'       => trim((string) (filter_input(INPUT_POST, 'nombre', FILTER_DEFAULT) ?? '')),
                'precio'       => filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT),
                'stock'        => filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT),
            ];

            $proveedoresIds = $_POST['proveedores'] ?? [];

            if (
                $datosProducto['id'] > 0 &&
                $datosProducto['precio'] !== false && $datosProducto['precio'] !== null &&
                $datosProducto['categoria_id'] !== false && $datosProducto['categoria_id'] !== null &&
                $datosProducto['stock'] !== false && $datosProducto['stock'] !== null &&
                !empty($datosProducto['nombre']) && !empty($datosProducto['codigo'])
            ) {
                $success = ProductoModel::actualizarProductosConProveedoresModel(
                    $datosProducto,
                    (array) $proveedoresIds
                );

                if ($success) {
                    header('Location: index.php?action=productos_listado&msg=updated');
                    exit;
                }
            }

            header('Location: index.php?action=productos_listado&msg=error');
            exit;
        }
    }

    public function obtenerProductoPorIdController(int $id): array | false
    {
        return ProductoModel::obtenerProductoPorIdModel($id);
    }

    public function obtenerProveedoresAsignadosController(int $id): array
    {
        return ProductoModel::obtenerProveedoresAsignadosModel($id);
    }

    public function eliminarProductoController(int $id): bool
    {
        return ProductoModel::eliminarProductoModel($id);
    }
}
