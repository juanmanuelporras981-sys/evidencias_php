<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

class FormularioController
{
    public function cargarPlantilla(): void
    {
        include \dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'template.php';
    }

    public function traerPaginaController(): void
    {
        $action = isset($_GET['action']) && is_string($_GET['action'])
            ? $_GET['action']
            : 'index';

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = \dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        if (is_file($rutaModulo)) {
            include $rutaModulo;
        }
    }
}
