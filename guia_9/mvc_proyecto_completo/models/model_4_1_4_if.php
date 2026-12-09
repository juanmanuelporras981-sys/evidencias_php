<?php
declare(strict_types=1);

/**
 * ARCHIVO: models/model_if_referencia.php (Componente 4 - Version 4.1.4 con if/elseif)
 * DESCRIPCION: Modelo encargado de validar y retornar las rutas de los modulos
 */
class EnlacesPaginasIf
{
    /**
     * Valida el parametro enviado por el controlador contra la Lista Blanca
     */
    public static function enlacesPaginasModel(string $enlacesModel): string
    {
        // LISTA BLANCA: Lista de modulos explicitamente autorizados
        if ($enlacesModel == "nosotros" ||
            $enlacesModel == "servicios" ||
            $enlacesModel == "contactenos") {
            $module = "views/modules/" . $enlacesModel . ".php";
        } elseif ($enlacesModel == "index") {
            // Caso por defecto para la URL raiz
            $module = "views/modules/inicio.php";
        } else {
            // Proteccion de Seguridad: Redireccion automatica si la variable no coincide
            $module = "views/modules/inicio.php";
        }

        return $module;
    }
}
