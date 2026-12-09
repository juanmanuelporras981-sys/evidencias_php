<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProductoModel;

class ProductoController
{
    /**
     * Captura la colección completa de productos desde el Modelo
     * para entregarla a la vista.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function listarProductos(): array
    {
        $modelo = new ProductoModel();
        return $modelo->obtenerTodos();
    }

    /**
     * Procesa el formulario rápido de alta de producto para pruebas en laboratorio
     * (incluyendo pruebas de desinfección XSS).
     */
    public static function registrarProductoController(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['codigo'])) {
            return;
        }

        $codigo    = trim((string) ($_POST['codigo'] ?? ''));
        $nombre    = trim((string) ($_POST['nombre'] ?? ''));
        $categoria = trim((string) ($_POST['categoria'] ?? ''));
        $precio    = (float) ($_POST['precio'] ?? 0);
        $stock     = (int) ($_POST['stock'] ?? 0);

        if ($codigo === '' || $nombre === '' || $categoria === '') {
            echo '<div class="alerta alerta-error">Código, nombre y categoría son obligatorios.</div>';
            return;
        }

        $modelo = new ProductoModel();
        $creado = $modelo->registrarProducto([
            'codigo'    => $codigo,
            'nombre'    => $nombre,
            'categoria' => $categoria,
            'precio'    => $precio,
            'stock'     => $stock,
        ]);

        if ($creado) {
            echo '<div class="alerta alerta-exito">Producto registrado correctamente.</div>';
        } else {
            echo '<div class="alerta alerta-error">No se pudo registrar el producto (verifique que el código no esté duplicado).</div>';
        }
    }
}
