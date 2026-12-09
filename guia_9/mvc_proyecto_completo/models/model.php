<?php
declare(strict_types=1);

/**
 * ARCHIVO: models/model.php (Componente 5 - Version 4.1.5 modernizada con match en PHP 8.x)
 * DESCRIPCION: Modelo encargado de validar y retornar las rutas de los modulos
 */
class EnlacesPaginas
{
    /**
     * Valida el parametro enviado por el controlador contra la Lista Blanca
     */
    public static function enlacesPaginasModel(string $enlacesModel): string
    {
        return match ($enlacesModel) {
            "nosotros", "servicios", "contactenos" => "views/modules/" . $enlacesModel . ".php",
            "index" => "views/modules/inicio.php",
            default => "views/modules/inicio.php", // Lista blanca por defecto
        };
    }
}
