<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        // Lista blanca (whitelist): solo estas vistas se pueden incluir.
        $vistasPermitidas = [
            'inicio'              => 'views/modules/inicio.php',
            'ingreso'             => 'views/modules/ingreso.php',
            'registro'            => 'views/modules/registro.php',
            'usuarios'            => 'views/modules/usuarios.php',
            'login'               => 'views/modules/login.php',
            'dashboard'           => 'views/modules/dashboard.php',
            'editar'              => 'views/modules/editar.php',
            'borrar'              => 'views/modules/usuarios.php',
            'producto_registrar'  => 'views/modules/producto_registrar.php',
            'productos_crear'     => 'views/modules/productos_crear.php',
            'productos_listado'   => 'views/modules/productos_listado.php',
            'producto_listado'    => 'views/modules/producto_listado.php',
            'producto_editar'     => 'views/modules/producto_editar.php',
            'categoria_registrar' => 'views/modules/categoria_registrar.php',
            'proveedor_registrar' => 'views/modules/proveedor_registrar.php',
            'proveedor_listado'   => 'views/modules/proveedor_listado.php',
            'proveedor_editar'    => 'views/modules/proveedor_editar.php',
            'salir'               => 'views/modules/salir.php',
            'contacto'            => 'views/modules/contacto.php',
            'perfil'              => 'views/modules/perfil.php',
            'ok'                  => 'views/modules/ok.php',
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
