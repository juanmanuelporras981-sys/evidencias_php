<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

class PaginasController
{
    public function navegar(): void
    {
        $action = isset($_GET['action']) && is_string($_GET['action'])
            ? $_GET['action']
            : 'inicio';

        $rutaRelativa = Enlaces::obtenerRutaModulo($action);
        $rutaCompleta = \dirname(__DIR__) . DIRECTORY_SEPARATOR . $rutaRelativa;

        if (is_file($rutaCompleta)) {
            include $rutaCompleta;
        }
    }
}
