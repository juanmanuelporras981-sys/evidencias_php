<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'productos' => 'views/modules/productos.php',
            'inicio'    => 'views/modules/productos.php',
        ];

        if ($enlace === '' || $enlace === 'index') {
            return 'views/modules/productos.php';
        }

        if (array_key_exists($enlace, $vistasPermitidas) && file_exists($vistasPermitidas[$enlace])) {
            return $vistasPermitidas[$enlace];
        }

        return 'views/modules/error404.php';
    }
}
