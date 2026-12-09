<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        // Lista blanca (whitelist): solo estas vistas se pueden incluir.
        $vistasPermitidas = [
            'inicio'    => 'views/modules/inicio.php',
            'ingreso'   => 'views/modules/ingreso.php',
            'registro'  => 'views/modules/registro.php',
            'usuarios'  => 'views/modules/usuarios.php',
            'login'     => 'views/modules/login.php',
            'dashboard' => 'views/modules/dashboard.php',
            'editar'    => 'views/modules/editar.php',   // Guía 14 - Edición en dos fases
            'borrar'    => 'views/modules/usuarios.php', // Guía 14 - Soft Delete
            'salir'     => 'views/modules/salir.php',
            'contacto'  => 'views/modules/contacto.php',
            'perfil'    => 'views/modules/perfil.php',
            'ok'        => 'views/modules/ok.php',
        ];

        if (array_key_exists($enlace, $vistasPermitidas)) {
            $modulo = $vistasPermitidas[$enlace];
            if (file_exists($modulo)) {
                return $modulo;
            }
        }

        if ($enlace === 'index' || $enlace === '') {
            return 'views/modules/registro.php';
        }

        return 'views/modules/error404.php';
    }
}
