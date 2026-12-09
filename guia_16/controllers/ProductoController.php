<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\ProductoModel;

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

    public function registrarProductoController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'])) {
            $categoriaId = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
            $codigo      = trim((string) (filter_input(INPUT_POST, 'codigo', FILTER_DEFAULT) ?? ''));
            $nombre      = trim((string) (filter_input(INPUT_POST, 'nombre', FILTER_DEFAULT) ?? ''));
            $precio      = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
            $stock       = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

            if ($categoriaId === false || $categoriaId === null || $categoriaId <= 0 || $codigo === '' || $nombre === '' || $precio === false || $precio === null || $stock === false || $stock === null) {
                echo '<div class="alerta alerta-error">Error al registrar el producto. Verifique los datos y la categoría seleccionada.</div>';
                return;
            }

            $productoModel = new ProductoModel();
            $success = $productoModel->registrarProductoModel('productos', [
                'categoria_id' => $categoriaId,
                'codigo'       => $codigo,
                'nombre'       => $nombre,
                'precio'       => $precio,
                'stock'        => $stock,
            ]);

            if ($success) {
                header('Location: index.php?action=productos_listado&msg=creado');
                exit;
            } else {
                echo '<div class="alerta alerta-error">Error al registrar el producto. Verifique los datos y la categoría seleccionada.</div>';
            }
        }
    }

    public function listarProductosConCategoriasController(): array
    {
        $productoModel = new ProductoModel();
        return $productoModel->listarProductosConCategoriasModel();
    }
}
