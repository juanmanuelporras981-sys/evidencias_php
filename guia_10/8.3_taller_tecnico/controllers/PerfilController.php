<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Conexion;

class PerfilController
{
    public function obtenerDatosPerfil(): array
    {
        $db = (new Conexion())->conectar();

        return [
            'nombre'   => 'Aprendiz ADSO',
            'correo'   => 'aprendiz@sena.edu.co',
            'rol'      => 'Desarrollador Full Stack',
            'estadoDb' => $db !== null ? 'Conectado' : 'Sin conexion activa'
        ];
    }
}
