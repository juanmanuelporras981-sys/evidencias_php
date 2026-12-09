<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoriaModel;

class CategoriaController
{
    public static function registrarCategoriaController(): void
    {
        if (!isset($_POST['nombre'])) {
            return;
        }

        $datos = [
            'nombre'      => trim((string) $_POST['nombre']),
            'descripcion' => trim((string) ($_POST['descripcion'] ?? '')),
        ];

        $categoriaModel = new CategoriaModel();
        $respuesta = $categoriaModel->registrarCategoriaModel('categorias', $datos);

        if ($respuesta === 'ok') {
            echo '<div class="alerta alerta-exito">Categoría registrada correctamente.</div>';
        } else {
            echo '<div class="alerta alerta-error">Error al registrar la categoría.</div>';
        }
    }

    public static function listarCategoriasActController(): array
    {
        $categoriaModel = new CategoriaModel();
        return $categoriaModel->obtenerCategoriasModel();
    }
}
