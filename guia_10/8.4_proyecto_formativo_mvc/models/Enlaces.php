<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        $vistasPermitidas = [
            'inicio'           => 'views/modules/inicio.php',
            'catalogo'         => 'views/modules/catalogo.php',
            'registro_cliente' => 'views/modules/registro_cliente.php',
            'contacto'         => 'views/modules/contacto.php',
        ];

        if (array_key_exists($enlace, $vistasPermitidas)) {
            $ruta = $vistasPermitidas[$enlace];
            if (is_file($ruta)) {
                return $ruta;
            }
        }

        if ($enlace === 'index' || $enlace === '') {
            return 'views/modules/inicio.php';
        }

        return 'views/modules/error404.php';
    }
}
